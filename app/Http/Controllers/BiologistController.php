<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Sample;
use App\Services\CertificatePdfService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BiologistController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = Sample::with(['species', 'user', 'result']);

        if ($status && in_array($status, ['Pending', 'Received', 'Processing', 'Completed'], true)) {
            $query->where('status', $status);
        }

        $samples = $query->orderBy('created_at', 'desc')->get();

        $allSamples = Sample::all();
        $stats = [
            'total' => $allSamples->count(),
            'pending' => $allSamples->where('status', 'Pending')->count(),
            'received' => $allSamples->where('status', 'Received')->count(),
            'processing' => $allSamples->where('status', 'Processing')->count(),
            'completed' => $allSamples->where('status', 'Completed')->count(),
        ];

        return view('lab.samples', compact('samples', 'stats'));
    }

    public function scanQr(Request $request)
    {
        $rawInput = trim((string) $request->input('qr_code', ''));

        if ($rawInput !== '') {
            // Support scanning full /verify/{code} URLs, #ID, full UUID, or 8-char QR prefix
            $code = $rawInput;
            if (preg_match('#/verify/([^/?\#]+)#i', $rawInput, $matches)) {
                $code = $matches[1];
            }
            $codeClean = ltrim(trim($code), '#');

            $sample = Sample::where('qr_code', $codeClean)->first();

            if (!$sample && strlen($codeClean) >= 4) {
                $sample = Sample::where('qr_code', 'like', $codeClean . '%')->first();
            }

            if (!$sample && ctype_digit($codeClean)) {
                $sample = Sample::find((int) $codeClean);
            }

            if ($sample) {
                return redirect()
                    ->route('lab.sample.show', $sample->id)
                    ->with('success', 'Échantillon #' . $sample->id . ' localisé via QR BioTag.');
            }

            return back()
                ->withInput()
                ->with('error', 'Aucun échantillon trouvé pour le code « ' . $rawInput . ' ».');
        }

        $recentQueue = Sample::with(['species', 'user'])
            ->whereIn('status', ['Pending', 'Received', 'Processing'])
            ->latest()
            ->take(6)
            ->get();

        return view('lab.scan', compact('recentQueue'));
    }

    public function showSample($id)
    {
        $sample = Sample::with(['species', 'user', 'result.biologist'])->findOrFail($id);
        return view('lab.sample_show', compact('sample'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:Pending,Received,Processing,Completed']);
        $sample = Sample::findOrFail($id);
        $sample->update(['status' => $request->status]);

        $labels = [
            'Pending' => 'En attente',
            'Received' => 'Réceptionné',
            'Processing' => 'En cours PCR',
            'Completed' => 'Terminé',
        ];

        return back()->with('success', 'Statut de l\'échantillon #' . $sample->id . ' mis à jour : ' . ($labels[$request->status] ?? $request->status) . '.');
    }

    public function submitAnalysis(Request $request, $id)
    {
        $gelImageRules = ['nullable', 'file', 'max:5120'];

        if (extension_loaded('fileinfo')) {
            $gelImageRules[] = 'mimes:jpg,jpeg,png,gif,webp,tiff';
        } else {
            $gelImageRules[] = function ($attribute, $value, $fail) {
                $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'tiff'];
                $extension = strtolower($value->getClientOriginalExtension());

                if (!in_array($extension, $allowed, true)) {
                    $fail('Le fichier doit être une image valide de type JPG, JPEG, PNG, WEBP, GIF ou TIFF.');
                }
            };
        }

        $request->validate([
            'sex_result' => 'required|in:Male,Female,Inconclusive',
            'confidence_score' => 'required|integer|min:0|max:100',
            'quality_check' => 'required|in:Good,Bad',
            'comment' => 'nullable|string|max:2000',
            'gel_image' => $gelImageRules,
        ]);

        $sample = Sample::findOrFail($id);
        $gelImagePath = optional($sample->result)->gel_image_path;

        if ($request->hasFile('gel_image') && $request->file('gel_image')->isValid()) {
            if ($gelImagePath) {
                Storage::disk('public')->delete($gelImagePath);
                @unlink(public_path('storage/' . $gelImagePath));
            }

            $gelImage = $request->file('gel_image');
            $extension = strtolower($gelImage->getClientOriginalExtension());
            $filename = uniqid('gel_', true) . '.' . $extension;
            $targetDir = storage_path('app/public/gels');

            if (!file_exists($targetDir)) {
                mkdir($targetDir, 0755, true);
            }

            $gelImage->move($targetDir, $filename);
            $gelImagePath = 'gels/' . $filename;

            if (!is_link(public_path('storage'))) {
                $publicDir = public_path('storage/gels');
                if (!file_exists($publicDir)) {
                    mkdir($publicDir, 0755, true);
                }
                @copy($targetDir . DIRECTORY_SEPARATOR . $filename, $publicDir . DIRECTORY_SEPARATOR . $filename);
            }
        }

        Result::updateOrCreate(
            ['sample_id' => $sample->id],
            [
                'biologist_id' => Auth::id(),
                'sex_result' => $request->sex_result,
                'confidence_score' => $request->confidence_score,
                'quality_check' => $request->quality_check,
                'comment' => $request->comment,
                'gel_image_path' => $gelImagePath,
                'status' => 'validated',
            ]
        );

        $sample->update([
            'status' => 'Completed',
            'payment_required' => false,
        ]);

        return back()->with('success', 'Analyse signée et enregistrée. L\'échantillon #' . $sample->id . ' est marqué comme terminé.');
    }

    public function downloadCertificate($id, CertificatePdfService $pdf)
    {
        $sample = Sample::with(['species', 'user', 'result.biologist'])->findOrFail($id);

        if ($sample->status !== 'Completed' || !$sample->result) {
            abort(403, 'Le certificat n\'est disponible qu\'après validation de l\'analyse.');
        }

        $filename = 'Certificat_GenDerLab_' . $sample->id . '.pdf';

        return response($pdf->build($sample), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

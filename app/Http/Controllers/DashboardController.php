<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Sample;
use App\Models\Species;
use App\Services\CertificatePdfService;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.index');
        } elseif ($user->role === 'biologist') {
            return redirect()->route('lab.samples');
        }

        $samples = Sample::where('user_id', $user->id)
            ->with(['species', 'result'])
            ->latest()
            ->get();
        
        $species = Species::all();
        
        // Calculate profile completeness
        $profile_progress = 0;
        if($user->phone) $profile_progress += 33;
        if($user->address) $profile_progress += 33;
        if($user->breeder_id) $profile_progress += 34;

        return view('dashboard', compact('samples', 'species', 'profile_progress'));
    }

    public function verifyIndex(Request $request)
    {
        $raw = trim((string) $request->query('code', ''));
        $lookupError = null;

        if ($raw !== '') {
            $cleaned = $raw;
            if (preg_match('~/verify/([^/?#]+)~i', $raw, $m)) {
                $cleaned = $m[1];
            }

            $sample = Sample::where('qr_code', $cleaned)
                ->orWhere('qr_code', 'like', $cleaned . '%')
                ->when(preg_match('/^#?(\d+)$/', $cleaned, $idMatch), function ($q) use ($idMatch) {
                    $q->orWhere('id', (int) $idMatch[1]);
                })
                ->first();

            if ($sample) {
                return redirect()->route('verify.qr', $sample->qr_code);
            }

            $lookupError = "Aucun certificat trouvé pour « {$raw} ». Vérifiez le code QR BioTag ou la référence (#ID).";
        }

        return view('verify_lookup', [
            'queryCode' => $raw,
            'lookupError' => $lookupError,
        ]);
    }

    public function verifyQr($qr_code)
    {
        $sample = Sample::where('qr_code', $qr_code)
            ->with(['species', 'result.biologist', 'user'])
            ->first();

        if (!$sample) {
            return redirect()
                ->route('verify.index', ['code' => $qr_code]);
        }

        return view('verify', compact('sample'));
    }

    public function downloadPublicCertificate($qr_code, CertificatePdfService $pdf)
    {
        $sample = Sample::where('qr_code', $qr_code)
            ->with(['species', 'result.biologist', 'user'])
            ->firstOrFail();

        if ($sample->status !== 'Completed' || !$sample->result || !$sample->client_access_granted) {
            abort(403, 'Certificat non disponible au téléchargement public.');
        }

        $filename = 'Certificat_GenDerLab_' . $sample->id . '.pdf';

        return response($pdf->build($sample), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

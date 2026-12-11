<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\Species;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $now = now();
        $last30Count = Sample::where('created_at', '>=', $now->copy()->subDays(30))->count();
        $prev30Count = Sample::whereBetween('created_at', [
            $now->copy()->subDays(60),
            $now->copy()->subDays(30),
        ])->count();

        if ($prev30Count > 0) {
            $growth = (int) round((($last30Count - $prev30Count) / $prev30Count) * 100);
        } else {
            $growth = $last30Count > 0 ? 100 : 0;
        }

        $revenuePaid = Sample::where('is_paid', true)
            ->get(['estimated_price'])
            ->sum(fn ($s) => (int) ($s->estimated_price ?: 1500));

        $revenuePending = Sample::where('is_paid', false)
            ->get(['estimated_price'])
            ->sum(fn ($s) => (int) ($s->estimated_price ?: 1500));

        $stats = [
            'users' => User::count(),
            'samples' => Sample::count(),
            'species' => Species::count(),
            'revenue' => $revenuePaid,
            'revenue_pending' => $revenuePending,
            'growth' => $growth,
            'last30' => $last30Count,
        ];

        $status_dist = [
            'pending' => Sample::where('status', 'Pending')->count(),
            'received' => Sample::where('status', 'Received')->count(),
            'processing' => Sample::where('status', 'Processing')->count(),
            'completed' => Sample::where('status', 'Completed')->count(),
        ];

        $users = User::withCount('samples')->orderBy('id')->get();
        $samples = Sample::with(['species', 'user', 'result'])->latest()->get();
        $speciesList = Species::withCount('samples')->orderBy('name')->get();

        return view('admin.index', compact('stats', 'status_dist', 'users', 'samples', 'speciesList'));
    }

    public function toggleClientAccess(Request $request, $id)
    {
        $sample = Sample::findOrFail($id);
        $sample->update(['client_access_granted' => !$sample->client_access_granted]);

        $state = $sample->client_access_granted ? 'activé' : 'révoqué';

        return back()->with('success', "Accès client {$state} pour l'échantillon #{$sample->id}.");
    }

    public function togglePayment(Request $request, $id)
    {
        $sample = Sample::findOrFail($id);
        $nextPaid = !$sample->is_paid;
        $sample->update([
            'is_paid' => $nextPaid,
            'estimated_price' => $sample->estimated_price ?: 1500,
        ]);

        $label = $nextPaid ? 'marqué comme payé' : 'marqué en attente de paiement';

        return back()->with('success', "Échantillon #{$sample->id} {$label}.");
    }

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190|unique:users,email',
            'role' => 'required|in:client,biologist,admin',
            'password' => 'required|string|min:6|max:120',
            'breeder_id' => 'nullable|string|max:60',
        ], [
            'email.unique' => 'Cet email est déjà utilisé par un autre compte.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'breeder_id' => isset($validated['breeder_id']) ? trim($validated['breeder_id']) : null,
        ]);

        return back()->with('success', "Compte « {$user->name} » ({$user->role}) créé avec succès.");
    }

    public function updateUserRole(Request $request, $id)
    {
        $validated = $request->validate([
            'role' => 'required|in:client,biologist,admin',
        ]);

        $user = User::findOrFail($id);
        if ($user->id === Auth::id() && $validated['role'] !== 'admin') {
            return back()->with('error', 'Vous ne pouvez pas retirer votre propre rôle administrateur.');
        }

        $user->update(['role' => $validated['role']]);

        return back()->with('success', "Rôle de {$user->name} mis à jour : {$validated['role']}.");
    }

    public function destroyUser($id)
    {
        $user = User::withCount('samples')->findOrFail($id);
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Vous ne pouvez pas supprimer votre propre compte administrateur.');
        }

        if ($user->samples_count > 0) {
            return back()->with('error', "Impossible de supprimer « {$user->name} » : {$user->samples_count} dossier(s) y sont rattachés.");
        }

        $name = $user->name;
        $user->delete();

        return back()->with('success', "Utilisateur « {$name} » supprimé.");
    }

    public function exportCsv()
    {
        $samples = Sample::with(['species', 'user', 'result.biologist'])
            ->orderByDesc('id')
            ->get();

        $filename = 'genderlab_analyses_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($samples) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM for clean French characters in Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'ID', 'QR BioTag', 'Client', 'Email', 'Affixe', 'Espece', 'Analyse',
                'Support', 'Quantite', 'Statut', 'Prix DA', 'Paye', 'Acces Client',
                'Verdict', 'Confiance %', 'Biologiste', 'Date',
            ], ';');

            foreach ($samples as $s) {
                $sp = $s->custom_species_name ?: ($s->species->name ?? 'Espece');
                $price = (int) ($s->estimated_price ?: 1500);
                $verdict = match (optional($s->result)->sex_result) {
                    'Male' => 'Male (ZZ)',
                    'Female' => 'Femelle (ZW)',
                    'Inconclusive' => 'Non concluant',
                    default => '-',
                };

                fputcsv($out, [
                    '#' . $s->id,
                    $s->qr_code,
                    $s->user->name ?? '',
                    $s->user->email ?? '',
                    $s->user->breeder_id ?? '',
                    $sp,
                    \App\Models\Sample::formatAnalysisTypes($s->analysis_type),
                    $s->sample_type,
                    $s->quantity ?? 1,
                    $s->status,
                    $price,
                    $s->is_paid ? 'Oui' : 'Non',
                    $s->client_access_granted ? 'Oui' : 'Non',
                    $verdict,
                    optional($s->result)->confidence_score ?? '-',
                    optional(optional($s->result)->biologist)->name ?? '-',
                    $s->created_at?->format('Y-m-d H:i') ?? '',
                ], ';');
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function storeSpecies(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120|unique:species,name',
            'family' => 'required|string|max:120',
            'primer_set' => 'required|string|max:80',
            'description' => 'nullable|string|max:500',
        ], [
            'name.unique' => 'Cette espèce existe déjà dans le catalogue.',
        ]);

        $species = Species::create([
            'name' => trim($validated['name']),
            'family' => trim($validated['family']),
            'primer_set' => trim($validated['primer_set']),
            'description' => trim((string) ($validated['description'] ?? '')),
            'is_local' => true,
        ]);

        return back()->with('success', "Espèce « {$species->name} » ajoutée au catalogue.");
    }

    public function destroySpecies($id)
    {
        $species = Species::findOrFail($id);
        if ($species->samples()->exists()) {
            return back()->with('error', "Impossible de supprimer « {$species->name} » : des échantillons y sont rattachés.");
        }

        $name = $species->name;
        $species->delete();

        return back()->with('success', "Espèce « {$name} » supprimée du catalogue.");
    }

    public function destroySample(Request $request, $id)
    {
        $sample = Sample::with('result')->findOrFail($id);

        if ($sample->pre_scan_image_path) {
            Storage::disk('public')->delete($sample->pre_scan_image_path);
            @unlink(public_path('storage/' . $sample->pre_scan_image_path));
        }

        if ($sample->result && $sample->result->gel_image_path) {
            Storage::disk('public')->delete($sample->result->gel_image_path);
            @unlink(public_path('storage/' . $sample->result->gel_image_path));
        }

        $sample->delete();

        return back()->with('success', "Échantillon #{$id} supprimé avec succès.");
    }
}

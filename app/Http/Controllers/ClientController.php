<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\Species;
use App\Services\CertificatePdfService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    private const UNIT_PRICES = [
        'sexage' => 8000,
        'pathogens' => 3500,
        'parentage' => 10000,
    ];

    public function submitForm()
    {
        $species = Species::orderBy('name')->get();
        return view('client.submit', [
            'species' => $species,
            'unitPrices' => self::UNIT_PRICES,
        ]);
    }

    public function storeSample(Request $request)
    {
        $request->validate([
            'species_id' => 'required',
            'custom_species_name' => 'nullable|required_if:species_id,autre|string|max:120',
            'analysis_types' => 'nullable|array|min:1',
            'analysis_types.*' => 'in:sexage,pathogens,parentage',
            'analysis_type' => 'nullable|in:sexage,pathogens,parentage',
            'sample_type' => 'required|in:feather,blood,eggshell',
            'quantity' => 'required|integer|min:1|max:50',
            'delivery_method' => 'required|in:courier,dropoff',
            'notes' => 'nullable|string|max:500',
            'pre_scan_image' => 'sometimes|file|max:5120',
        ], [
            'custom_species_name.required_if' => 'Veuillez préciser le nom de l\'espèce si elle ne figure pas dans la liste.',
            'analysis_types.min' => 'Veuillez sélectionner au moins une prestation.',
        ]);

        $selectedTypes = $request->input('analysis_types');
        if (empty($selectedTypes) && $request->filled('analysis_type')) {
            $selectedTypes = [$request->input('analysis_type')];
        }
        $selectedTypes = Sample::parseAnalysisTypes(implode(',', (array) ($selectedTypes ?: ['sexage'])));

        $imagePath = null;
        if ($request->hasFile('pre_scan_image')) {
            $file = $request->file('pre_scan_image');
            if ($file && $file->isValid() && $file->getSize() > 0) {
                $extension = strtolower($file->getClientOriginalExtension());
                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
                    return back()
                        ->withErrors(['pre_scan_image' => 'Le fichier doit être une image JPG, JPEG, PNG, WEBP ou GIF.'])
                        ->withInput();
                }

                $filename = uniqid('pre_scan_', true) . '.' . $extension;
                $storagePath = storage_path('app/public/pre_scans');
                if (!file_exists($storagePath)) {
                    mkdir($storagePath, 0755, true);
                }
                $file->move($storagePath, $filename);
                $imagePath = 'pre_scans/' . $filename;

                // Ensure public/storage mirrors the file even when not a symlink on Windows/Docker
                $publicPath = public_path('storage/pre_scans');
                if (!is_link(public_path('storage'))) {
                    if (!file_exists($publicPath)) {
                        mkdir($publicPath, 0755, true);
                    }
                    @copy($storagePath . DIRECTORY_SEPARATOR . $filename, $publicPath . DIRECTORY_SEPARATOR . $filename);
                }
            }
        }

        $speciesId = $request->species_id;
        $customSpeciesName = null;
        if ($speciesId === 'autre') {
            $customSpeciesName = trim((string) $request->custom_species_name);
            $otherSp = Species::firstOrCreate(
                ['name' => 'Autre / Inconnue'],
                ['family' => 'Non spécifié', 'description' => 'Saisie libre / Espèce inconnue']
            );
            $speciesId = $otherSp->id;
        } else {
            Species::findOrFail($speciesId);
        }

        $analysisType = implode(',', $selectedTypes);
        $quantity = (int) $request->quantity;
        $unitSum = array_sum(array_map(fn (string $t) => self::UNIT_PRICES[$t] ?? 8000, $selectedTypes));
        $estimatedPrice = $unitSum * $quantity;

        $sample = Sample::create([
            'user_id' => Auth::id(),
            'species_id' => $speciesId,
            'custom_species_name' => $customSpeciesName,
            'analysis_type' => $analysisType,
            'sample_type' => $request->sample_type,
            'quantity' => $quantity,
            'delivery_method' => $request->delivery_method,
            'notes' => $request->notes,
            'qr_code' => Str::uuid()->toString(),
            'status' => 'Pending',
            'is_paid' => false,
            'estimated_price' => $estimatedPrice,
            'payment_required' => false,
            'pre_scan_image_path' => $imagePath,
        ]);

        app(WhatsAppNotificationService::class)->notifyNewSample($sample);

        return redirect()
            ->route('client.sample.show', $sample->id)
            ->with('success', 'Échantillon #' . $sample->id . ' enregistré avec succès. Imprimez votre QR BioTag et joignez-le à votre prélèvement.');
    }

    public function showSample($id)
    {
        $sample = Sample::where('user_id', Auth::id())
            ->with(['species', 'result'])
            ->findOrFail($id);

        if ($sample->status === 'Completed' && $sample->result) {
            $sample->load('result.biologist');
        }

        return view('client.sample_show', compact('sample'));
    }

    public function destroySample($id)
    {
        $sample = Sample::where('user_id', Auth::id())->findOrFail($id);

        if ($sample->status !== 'Pending') {
            return back()->with('error', 'Impossible d\'annuler un échantillon déjà réceptionné ou en cours d\'analyse.');
        }

        if ($sample->pre_scan_image_path) {
            Storage::disk('public')->delete($sample->pre_scan_image_path);
            @unlink(public_path('storage/' . $sample->pre_scan_image_path));
        }

        $sample->delete();

        return redirect()->route('dashboard')->with('success', 'Demande #' . $id . ' annulée avec succès.');
    }

    public function assistantChat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => 'required|string|max:400',
        ]);

        $q = mb_strtolower(trim($validated['question']), 'UTF-8');
        $user = Auth::user();
        $speciesList = Species::all();

        // 1. Check if question mentions a species in the database
        foreach ($speciesList as $sp) {
            $nameLower = mb_strtolower($sp->name, 'UTF-8');
            $familyLower = mb_strtolower((string) $sp->family, 'UTF-8');
            $words = array_filter(explode(' ', $nameLower), fn ($w) => mb_strlen($w) >= 3);
            $matched = str_contains($q, $nameLower) || ($familyLower !== '' && str_contains($q, $familyLower));
            if (!$matched) {
                foreach ($words as $w) {
                    if (str_contains($q, $w)) {
                        $matched = true;
                        break;
                    }
                }
            }
            if ($matched) {
                $primer = $sp->primer_set ?: 'Protocole CHD1 universel';
                return response()->json([
                    'reply' => "L'espèce {$sp->name} (famille {$sp->family}) est référencée dans notre base avec le jeu d'amorces {$primer}. Prélèvement recommandé : 3 à 4 plumes pectorales avec bulbe intact (8 000 DA / test de sexage, résultat sous 24–72 h).",
                ]);
            }
        }

        // 2. Check if user asks about their own samples / status
        if (str_contains($q, 'statut') || str_contains($q, 'suivi') || str_contains($q, 'échantillon') || str_contains($q, 'echantillon') || str_contains($q, 'résultat') || str_contains($q, 'resultat') || str_contains($q, 'mon test')) {
            $latest = Sample::where('user_id', $user->id)->with('species')->latest()->first();
            $total = Sample::where('user_id', $user->id)->count();
            if ($latest) {
                $spName = $latest->custom_species_name ?: ($latest->species->name ?? 'Espèce');
                $statusMap = [
                    'Pending' => 'En attente d\'envoi/réception',
                    'Received' => 'Réceptionné au laboratoire',
                    'Processing' => 'En cours d\'amplification PCR',
                    'Completed' => 'Analyse terminée',
                ];
                $statusLabel = $statusMap[$latest->status] ?? $latest->status;
                return response()->json([
                    'reply' => "Vous avez {$total} analyse(s) enregistrée(s). Votre dernier dossier (#{$latest->id} — {$spName}) est actuellement au statut : {$statusLabel}.",
                ]);
            }
            return response()->json([
                'reply' => "Vous n'avez encore aucun échantillon enregistré. Remplissez l'étape 1 ci-dessus pour générer votre premier QR BioTag.",
            ]);
        }

        // 3. Domain responses grounded in platform rules
        if (str_contains($q, 'plume')) {
            return response()->json([
                'reply' => 'Pour les plumes : prélevez 3 à 4 petites plumes pectorales ou ventrales avec leur bulbe (calamus) intact. Ne coupez jamais aux ciseaux et ne touchez pas la base avec les doigts.',
            ]);
        }
        if (str_contains($q, 'sang') || str_contains($q, 'fta') || str_contains($q, 'buvard')) {
            return response()->json([
                'reply' => 'Pour le sang : déposez 1 à 2 gouttes sur papier buvard stérile ou carte FTA, laissez sécher 10 minutes à l\'abri de la poussière et isolez chaque oiseau dans un sachet distinct.',
            ]);
        }
        if (str_contains($q, 'coquille') || str_contains($q, 'oeuf') || str_contains($q, 'œuf')) {
            return response()->json([
                'reply' => 'Pour la coquille : récupérez un fragment contenant la membrane interne juste après l\'éclosion, laissez sécher naturellement et placez-le dans un tube/sachet individuel.',
            ]);
        }
        if (str_contains($q, 'prix') || str_contains($q, 'tarif') || str_contains($q, 'coût') || str_contains($q, 'cout') || str_contains($q, 'da')) {
            return response()->json([
                'reply' => 'Tarifs estimatifs : Sexage ADN = 8 000 DA / unité · Test de Parenté = 10 000 DA / unité · Bilan Pathogènes PCR = 3 500 DA / unité. Le total est calculé automatiquement selon la quantité choisie.',
            ]);
        }
        if (str_contains($q, 'délai') || str_contains($q, 'delai') || str_contains($q, 'temps') || str_contains($q, 'combien')) {
            return response()->json([
                'reply' => 'Les analyses sont réalisées 100% en Algérie. Comptez 24 à 72 h ouvrées dès la réception de votre prélèvement au laboratoire.',
            ]);
        }
        if (str_contains($q, 'livraison') || str_contains($q, 'postal') || str_contains($q, 'dépôt') || str_contains($q, 'depot') || str_contains($q, 'adresse') || str_contains($q, 'envoyer')) {
            return response()->json([
                'reply' => 'Deux options : Envoi Postal (glissez le prélèvement sec dans une enveloppe avec le QR BioTag imprimé) ou Dépôt direct au laboratoire. Contact : 0669 08 47 02 / info.genderlab.dz@gmail.com.',
            ]);
        }

        $names = $speciesList->pluck('name')->implode(', ');
        return response()->json([
            'reply' => "Je peux vérifier votre suivi, les protocoles (plume, sang, coquille), les tarifs (3 500 à 10 000 DA), les délais (24–72 h) ou nos espèces indexées ({$names}). Que souhaitez-vous savoir ?",
        ]);
    }

    public function instructionsPage()
    {
        return view('client.instructions');
    }

    public function printReport($id)
    {
        $sample = Sample::where('user_id', Auth::id())
            ->with(['species', 'result', 'user', 'result.biologist'])
            ->findOrFail($id);

        if ($sample->status !== 'Completed') {
            abort(403, 'Report not available until the analysis is completed.');
        }

        if (!$sample->client_access_granted) {
            abort(403, 'Report not available until the administrator grants access.');
        }

        return view('client.pdf', compact('sample'));
    }

    public function downloadReport($id, CertificatePdfService $pdf)
    {
        $sample = Sample::where('user_id', Auth::id())
            ->with(['species', 'result.biologist', 'user'])
            ->findOrFail($id);

        if ($sample->status !== 'Completed' || !$sample->result) {
            abort(403, 'Le rapport n\'est pas disponible tant que l\'analyse n\'est pas terminée.');
        }

        if (!$sample->client_access_granted) {
            abort(403, 'L\'accès au certificat n\'a pas encore été activé.');
        }

        $filename = 'Certificat_GenDerLab_' . $sample->id . '.pdf';

        return response($pdf->build($sample), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function downloadQr($id)
    {
        $sample = Sample::where('user_id', Auth::id())->findOrFail($id);
        $verifyUrl = route('verify.qr', $sample->qr_code);

        $response = Http::timeout(10)->get('https://api.qrserver.com/v1/create-qr-code/', [
            'size' => '400x400',
            'format' => 'png',
            'data' => $verifyUrl,
        ]);

        if (!$response->successful() || empty($response->body())) {
            return back()->with('error', 'Impossible de générer l\'image du code QR pour le moment. Veuillez réessayer.');
        }

        $filename = 'QR_BioTag_GenDerLab_' . $sample->id . '.png';

        return response($response->body(), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Certificat d'Analyse ADN #{{ $sample->id }} — GenDer Lab</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print {
            body { background: #ffffff !important; padding: 0 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none !important; }
            .a4-page { box-shadow: none !important; border: 1px solid #cbd5e1 !important; margin: 0 auto !important; }
        }
        body { font-family: 'Inter', 'Helvetica Neue', Arial, sans-serif; background: #e2e8f0; padding: 24px; }
        .a4-page { max-width: 820px; margin: 0 auto; background: #ffffff; padding: 38px 46px; box-shadow: 0 20px 50px -12px rgba(15, 23, 42, 0.18); border-top: 6px solid #0f172a; }
    </style>
</head>
@php
    $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce non spécifiée');
    $speciesFamily = $sample->species->family ?? 'Non spécifiée';
    $primerSet = $sample->species->primer_set ?: 'CHD1 Universel';
    $analysisLabel = match($sample->analysis_type ?? 'sexage') {
        'pathogens' => 'Bilan Pathogènes (PCR)',
        'parentage' => 'Test de Parenté ADN',
        default => 'Sexage Moléculaire Aviaire (PCR)',
    };
    $sampleTypeLabel = match($sample->sample_type) {
        'feather' => 'Plume',
        'blood' => 'Sang',
        'eggshell' => 'Coquille',
        default => ucfirst($sample->sample_type),
    };
    $refCode = 'GL-' . date('Y') . '-' . str_pad((string) $sample->id, 5, '0', STR_PAD_LEFT);
    $checksum = strtoupper(substr(hash('sha256', $sample->id . '|' . $sample->qr_code), 0, 16));
    $verifyUrl = route('verify.qr', $sample->qr_code);
@endphp
<body class="text-slate-800">
    <div class="text-center mb-6 no-print flex items-center justify-center gap-3 flex-wrap">
        <a href="{{ route('client.sample.download', $sample->id) }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-wider py-3 px-6 rounded-xl shadow">
            Télécharger le fichier PDF
        </a>
        <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider py-3 px-6 rounded-xl shadow cursor-pointer">
            Imprimer en PDF
        </button>
        <a href="{{ route('client.sample.show', $sample->id) }}" class="ml-2 text-indigo-700 hover:underline font-bold text-sm">Retour au dossier</a>
    </div>

    <div class="a4-page relative rounded-xl">
        <!-- Header -->
        <div class="flex flex-wrap justify-between items-start gap-4 border-b-2 border-cyan-500 pb-5 mb-6">
            <div class="flex items-start gap-4">
                <img src="{{ asset('images/logo.png') }}" alt="GenDer Lab" class="h-14 w-14 object-contain rounded-xl border border-slate-200 p-1 bg-white">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">GenDer Lab</h1>
                    <p class="text-xs text-indigo-700 uppercase font-bold tracking-widest mt-0.5">Laboratoire de Sexage Moléculaire &amp; Diagnostic Aviaire</p>
                    <p class="text-xs text-slate-500 mt-1.5">Algérie • info.genderlab.dz@gmail.com • 06 69 08 47 02</p>
                </div>
            </div>
            <div class="text-right">
                <span class="inline-block bg-slate-900 text-cyan-300 font-mono text-xs font-bold px-3 py-1 rounded-lg">{{ $refCode }}</span>
                <p class="text-xs text-slate-500 mt-1.5">Dossier #{{ $sample->id }} • Émis le {{ $sample->result->updated_at->format('d/m/Y') }}</p>
                <p class="text-[11px] font-mono text-slate-400">SHA-256 : {{ $checksum }}</p>
            </div>
        </div>

        <h2 class="text-lg font-black text-center uppercase tracking-widest mb-6 text-slate-900 bg-slate-100 border border-slate-200 py-2.5 rounded-lg">
            Certificat Officiel d'Analyse Génétique
        </h2>

        <!-- Data Grids -->
        <div class="grid grid-cols-1 sm:grid-cols-2 print:grid-cols-2 gap-6 mb-6">
            <div class="border border-slate-200 border-t-4 border-t-indigo-600 rounded-xl p-4 bg-slate-50/50">
                <h3 class="text-xs font-black text-indigo-700 uppercase tracking-wider mb-2">Demandeur / Éleveur</h3>
                <p class="text-base font-bold text-slate-900">{{ $sample->user->name }}</p>
                <p class="text-xs text-slate-600 mt-1">{{ $sample->user->email }}</p>
                <p class="text-xs text-slate-600 mt-1"><strong>Affixe / ID :</strong> {{ $sample->user->breeder_id ?: 'Non renseigné' }}</p>
                <p class="text-xs text-slate-600 mt-0.5"><strong>Téléphone :</strong> {{ $sample->user->phone ?: 'Non renseigné' }}</p>
                <p class="text-xs text-slate-600 mt-0.5"><strong>Enregistré le :</strong> {{ $sample->created_at->format('d/m/Y') }}</p>
            </div>

            <div class="border border-slate-200 border-t-4 border-t-cyan-500 rounded-xl p-4 bg-slate-50/50">
                <h3 class="text-xs font-black text-cyan-700 uppercase tracking-wider mb-2">Spécimen &amp; Protocole PCR</h3>
                <p class="text-base font-bold italic text-slate-900">{{ $speciesName }}</p>
                <p class="text-xs text-slate-600 mt-1"><strong>Famille :</strong> {{ $speciesFamily }} • <strong>Amorce :</strong> <span class="font-mono">{{ $primerSet }}</span></p>
                <p class="text-xs text-slate-600 mt-0.5"><strong>Analyse :</strong> {{ $analysisLabel }}</p>
                <p class="text-xs text-slate-600 mt-0.5"><strong>Support :</strong> {{ $sampleTypeLabel }} (×{{ $sample->quantity ?? 1 }}) • <strong>ADN :</strong> {{ $sample->result->quality_check == 'Good' ? 'Optimale' : 'Dégradée' }}</p>
                <p class="text-xs text-slate-600 mt-0.5"><strong>Bague / Réf. :</strong> {{ $sample->notes ?: 'Non renseignée' }}</p>
            </div>
        </div>

        <!-- Result Box -->
        <div class="border-2 {{ $sample->result->sex_result === 'Male' ? 'border-indigo-500 bg-indigo-50/60' : ($sample->result->sex_result === 'Female' ? 'border-pink-500 bg-pink-50/60' : 'border-slate-300 bg-slate-50') }} p-6 text-center rounded-xl mb-6">
            <h3 class="text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Résultat Biologique Certifié</h3>

            @if($sample->result->sex_result == 'Male')
                <div class="text-4xl font-black text-indigo-700 mb-1">♂ MÂLE (ZZ)</div>
                <p class="text-xs italic text-slate-600">Profil homogamétique ZZ — 1 bande CHD1-Z amplifiée</p>
            @elseif($sample->result->sex_result == 'Female')
                <div class="text-4xl font-black text-pink-700 mb-1">♀ FEMELLE (ZW)</div>
                <p class="text-xs italic text-slate-600">Profil hétérogamétique ZW — 2 bandes CHD1-Z &amp; CHD1-W amplifiées</p>
            @else
                <div class="text-3xl font-black text-slate-700 mb-1">NON CONCLUANT</div>
                <p class="text-xs italic text-slate-600">Amplification insuffisante — Nouveau prélèvement conseillé</p>
            @endif

            <div class="inline-block mt-3 bg-white border border-slate-200 px-4 py-1 rounded-full text-xs font-bold {{ $sample->result->confidence_score >= 90 ? 'text-emerald-700' : 'text-amber-600' }}">
                Indice de confiance validé : {{ $sample->result->confidence_score }}% • Statut : CERTIFIÉ
            </div>
        </div>

        <!-- Method Strip -->
        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-6">
            <h4 class="text-[11px] font-black text-slate-700 uppercase tracking-wider mb-1">Méthode analytique &amp; contrôle moléculaire</h4>
            <p class="text-xs text-slate-600 leading-relaxed">
                Extraction de l'ADN génomique suivie d'une amplification PCR du gène conservé CHD1 (chromosomes sexuels Z et W aviaires) et séparation par électrophorèse sur gel d'agarose. Témoins positif et négatif validés lors de la série.
            </p>
        </div>

        <!-- Comments & Optional Gel -->
        <div class="border border-slate-200 rounded-xl p-4 mb-6 {{ $sample->result->gel_image_path ? 'grid grid-cols-3 gap-4 items-center' : '' }}">
            @if($sample->result->gel_image_path)
                <div>
                    <img src="{{ asset('storage/' . $sample->result->gel_image_path) }}" alt="Gel PCR" class="w-full max-h-32 object-contain rounded-lg border border-slate-200 bg-slate-900">
                </div>
            @endif
            <div class="{{ $sample->result->gel_image_path ? 'col-span-2' : '' }}">
                <h3 class="text-xs font-black text-indigo-700 uppercase tracking-wider mb-1">Observations du biologiste</h3>
                <p class="text-xs text-slate-700 italic leading-relaxed">
                    {{ $sample->result->comment ?: 'Amplification PCR conforme aux standards qualité du laboratoire GenDer Lab.' }}
                </p>
            </div>
        </div>

        <!-- Auth QR & Signature -->
        <div class="flex flex-wrap justify-between items-center gap-6 pt-5 border-t border-slate-200">
            <div class="flex items-center gap-4">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=92x92&data={{ urlencode($verifyUrl) }}" alt="QR Code" class="w-20 h-20 rounded-lg border border-slate-200 p-1 bg-white">
                <div>
                    <p class="text-[11px] font-black uppercase text-slate-700">Authentification en ligne</p>
                    <p class="text-[11px] text-indigo-700 font-mono break-all max-w-xs">{{ $verifyUrl }}</p>
                    <p class="text-[11px] text-slate-400 font-mono mt-1">UUID : {{ $sample->qr_code }}</p>
                </div>
            </div>

            <div class="relative border border-indigo-200 bg-indigo-50/40 rounded-xl px-6 py-4 min-w-[220px]">
                <p class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Validé par le laboratoire</p>
                <p class="text-base font-black text-slate-900 mt-1">{{ $sample->result->biologist->name ?? 'Biologiste GenDer Lab' }}</p>
                <p class="text-[11px] italic text-slate-500">Signature numérique certifiée • {{ $sample->result->updated_at->format('d/m/Y') }}</p>
            </div>
        </div>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vérification BioScan #{{ $sample->id }} — GenDer Lab</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css'])
        <style>
            @media print {
                body { background: #ffffff !important; color: #0f172a !important; }
                .no-print { display: none !important; }
                .print-card { background: #ffffff !important; color: #0f172a !important; border: 1px solid #cbd5e1 !important; box-shadow: none !important; }
                .print-card * { color: #0f172a !important; }
            }
        </style>
    </head>
    @php
        $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce non spécifiée');
        $sampleTypeLabel = match($sample->sample_type) {
            'feather' => 'Plume',
            'blood' => 'Sang',
            'eggshell' => 'Coquille',
            default => ucfirst($sample->sample_type),
        };
        $statusColors = [
            'Pending' => 'bg-slate-500/20 text-slate-200 border-slate-400/30',
            'Received' => 'bg-blue-500/20 text-blue-200 border-blue-400/30',
            'Processing' => 'bg-amber-500/20 text-amber-200 border-amber-400/30',
            'Completed' => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/30',
        ];
        $statusLabel = [
            'Pending' => 'EN ATTENTE',
            'Received' => 'RÉCEPTIONNÉ',
            'Processing' => 'EN COURS PCR',
            'Completed' => 'CERTIFIÉ',
        ];
    @endphp
    <body class="font-inter antialiased hero-bg min-h-screen flex items-center justify-center p-6 relative">
        <div class="max-w-xl w-full relative z-10">
            <!-- Header Logo -->
            <div class="text-center mb-8">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 mb-4 no-print">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-xl">
                        <img src="{{ asset('images/logo.png') }}" alt="GenDer Lab" class="w-8 h-8 object-contain">
                    </div>
                    <span class="font-outfit font-black text-2xl text-white tracking-tight">GenDer <span class="text-cyan-300">Lab</span></span>
                </a>
                <h1 class="font-outfit font-black text-2xl text-white tracking-tight">Vérification d'Authenticité Moléculaire</h1>
                <p class="text-xs font-semibold text-cyan-200/70 uppercase tracking-widest mt-1">Registre Officiel QR BioTag</p>
            </div>

            <!-- Certificate Card -->
            <div class="bg-slate-950/85 backdrop-blur-xl border border-white/15 rounded-3xl p-8 sm:p-10 shadow-2xl print-card">
                <!-- Specimen & Status Header -->
                <div class="flex flex-wrap justify-between items-start gap-4 mb-8 pb-6 border-b border-white/10">
                    <div>
                        <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mb-1">Dossier Spécimen</p>
                        <h2 class="text-white font-outfit font-black text-3xl">#{{ $sample->id }}</h2>
                        <p class="text-xs font-mono text-cyan-300 mt-1">{{ $sample->qr_code }}</p>
                    </div>
                    <span class="px-4 py-1.5 rounded-xl border {{ $statusColors[$sample->status] ?? 'bg-white/10 text-white border-white/20' }} text-xs font-extrabold uppercase tracking-wider">
                        {{ $statusLabel[$sample->status] ?? $sample->status }}
                    </span>
                </div>

                <!-- Telemetry Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-8">
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Espèce</p>
                        <p class="text-white font-bold text-sm italic">{{ $speciesName }}</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Éleveur</p>
                        <p class="text-white font-bold text-sm">{{ $sample->user->breeder_id ?: $sample->user->name }}</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Support PCR</p>
                        <p class="text-white font-bold text-sm">{{ $sampleTypeLabel }} (×{{ $sample->quantity ?? 1 }})</p>
                    </div>
                    <div class="bg-white/5 border border-white/10 p-4 rounded-2xl">
                        <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1">Date d'enregistrement</p>
                        <p class="text-white font-bold text-sm">{{ $sample->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>

                <!-- Result Area -->
                <div class="pt-6 border-t border-white/10">
                    @if($sample->status === 'Completed' && $sample->result)
                        @if($sample->client_access_granted)
                            <div class="text-center py-8 px-6 bg-emerald-950/60 rounded-3xl border border-emerald-400/30">
                                <p class="text-emerald-300 text-[11px] font-bold uppercase tracking-widest mb-5">Certificat ADN Authentique</p>

                                @if($sample->result->sex_result === 'Male')
                                    <div class="inline-flex w-20 h-20 bg-indigo-600 rounded-full items-center justify-center text-white text-4xl font-black shadow-lg">♂</div>
                                    <h3 class="mt-4 text-white font-outfit font-black text-4xl tracking-tight">MÂLE (ZZ)</h3>
                                @elseif($sample->result->sex_result === 'Female')
                                    <div class="inline-flex w-20 h-20 bg-pink-600 rounded-full items-center justify-center text-white text-4xl font-black shadow-lg">♀</div>
                                    <h3 class="mt-4 text-white font-outfit font-black text-4xl tracking-tight">FEMELLE (ZW)</h3>
                                @else
                                    <div class="inline-flex w-20 h-20 bg-slate-700 rounded-full items-center justify-center text-white text-4xl font-black">?</div>
                                    <h3 class="mt-4 text-white font-outfit font-black text-3xl tracking-tight">NON CONCLUANT</h3>
                                @endif

                                <div class="mt-6 grid grid-cols-2 gap-4 max-w-sm mx-auto">
                                    <div class="bg-slate-900/80 border border-white/10 rounded-2xl p-3">
                                        <span class="block text-[10px] font-bold text-slate-400 uppercase">Confiance</span>
                                        <span class="text-emerald-300 font-black text-xl tabular-nums">{{ $sample->result->confidence_score }}%</span>
                                    </div>
                                    <div class="bg-slate-900/80 border border-white/10 rounded-2xl p-3">
                                        <span class="block text-[10px] font-bold text-slate-400 uppercase">Qualité ADN</span>
                                        <span class="text-cyan-300 font-black text-xl">{{ $sample->result->quality_check === 'Good' ? 'OPTIMALE' : 'FAIBLE' }}</span>
                                    </div>
                                </div>

                                @if($sample->result->gel_image_path)
                                    <div class="mt-6 text-left">
                                        <p class="text-[11px] font-bold text-slate-300 uppercase mb-2">Cliché d'électrophorèse PCR</p>
                                        <img src="{{ asset('storage/' . $sample->result->gel_image_path) }}" alt="Gel d'électrophorèse" class="w-full max-h-56 object-contain rounded-2xl border border-white/15 bg-slate-900">
                                    </div>
                                @endif

                                @if($sample->result->comment)
                                    <div class="mt-6 bg-slate-900/85 text-slate-200 p-4 rounded-2xl border border-white/10 text-left">
                                        <p class="text-[10px] uppercase font-bold text-slate-400 mb-1">Observations du biologiste</p>
                                        <p class="text-sm italic">"{{ $sample->result->comment }}"</p>
                                    </div>
                                @endif

                                <p class="mt-5 text-xs text-slate-300">
                                    Validé par <strong class="text-white">{{ $sample->result->biologist->name ?? 'Biologiste GenDer Lab' }}</strong>
                                    le {{ $sample->result->updated_at->format('d/m/Y') }}
                                </p>

                                <div class="mt-6 flex flex-wrap justify-center gap-3 no-print">
                                    <a href="{{ route('verify.download', $sample->qr_code) }}"
                                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 text-xs font-extrabold uppercase tracking-wider transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                        Télécharger le PDF
                                    </a>
                                    <button type="button" onclick="window.print()"
                                            class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold uppercase tracking-wider border border-white/15 transition cursor-pointer">
                                        Imprimer le justificatif
                                    </button>
                                    @if(auth()->check() && auth()->id() === $sample->user_id)
                                        <a href="{{ route('client.sample.pdf', $sample->id) }}" target="_blank"
                                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold uppercase tracking-wider border border-white/15 transition">
                                            Aperçu A4
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @else
                            <div class="text-center py-10">
                                <h4 class="text-xl font-black text-white font-outfit">Résultat en attente de validation</h4>
                                <p class="mt-2 text-xs text-slate-300">L'analyse est terminée en laboratoire, l'accès public au certificat n'est pas encore activé par l'administration.</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-10">
                            <div class="w-14 h-14 mx-auto mb-4 border-4 border-cyan-400 border-t-transparent rounded-full animate-spin no-print"></div>
                            <h4 class="text-xl font-black text-white font-outfit">Analyse en cours</h4>
                            <p class="mt-2 text-xs text-slate-300">Le prélèvement est en cours de traitement au laboratoire GenDer Lab.</p>
                        </div>
                    @endif
                </div>

                <div class="mt-8 pt-6 border-t border-white/10 flex items-center justify-between text-[11px] text-slate-400">
                    <span>GenDer Lab · Algérie</span>
                    <div class="flex items-center gap-4 no-print">
                        <a href="{{ route('verify.index') }}" class="text-slate-300 hover:text-white font-semibold">Vérifier un autre QR</a>
                        <a href="{{ url('/') }}" class="text-cyan-300 hover:underline font-semibold">Retour au site</a>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>

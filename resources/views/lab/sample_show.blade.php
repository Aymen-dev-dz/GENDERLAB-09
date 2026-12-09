<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    Console Labo : Échantillon <span class="bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 px-3 py-1 rounded-lg font-mono text-2xl">#{{ $sample->id }}</span>
                </h2>
                <p class="text-slate-300 text-sm mt-1">Protocole PCR, lecture d'électrophorèse et certification biologique.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 self-start">
                @if($sample->status === 'Completed' && $sample->result)
                    <a href="{{ route('lab.sample.download', $sample->id) }}"
                       class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider bg-cyan-400 hover:bg-cyan-300 text-slate-950 px-4 py-2.5 rounded-xl shadow transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Télécharger PDF
                    </a>
                @endif
                <a href="{{ route('lab.samples') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white bg-white/10 hover:bg-white/15 px-4 py-2.5 rounded-xl border border-white/10 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour à la file
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce');
        $sampleTypeLabel = match($sample->sample_type) {
            'feather' => 'Plume',
            'blood' => 'Sang',
            'eggshell' => 'Coquille',
            default => ucfirst($sample->sample_type),
        };
        $analysisLabel = match($sample->analysis_type ?? 'sexage') {
            'pathogens' => 'Bilan Pathogènes (PCR)',
            'parentage' => 'Test de Parenté',
            default => 'Sexage ADN (PCR)',
        };
        $deliveryLabel = ($sample->delivery_method ?? 'courier') === 'dropoff' ? 'Dépôt direct au labo' : 'Envoi postal';
    @endphp

    <div class="py-10 bg-slate-50 min-h-screen"
         x-data="gelAnalyzer({
             initialSex: @js(old('sex_result', optional($sample->result)->sex_result ?? '')),
             initialScore: @js(old('confidence_score', optional($sample->result)->confidence_score ?? 99)),
             initialComment: @js(old('comment', optional($sample->result)->comment ?? '')),
             speciesName: @js($speciesName),
             primerSet: @js($sample->species->primer_set ?? 'CHD1 Universel')
         })">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-6 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-6 py-4 rounded-2xl">
                    <p class="font-bold text-xs uppercase tracking-wider mb-1">Erreur de validation</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left Telemetry & Status Column -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white shadow-sm rounded-3xl p-6 sm:p-7 border border-slate-200/80 space-y-5">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Paramètres biologiques</span>
                            <span class="text-xs font-mono font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg">{{ substr($sample->qr_code, 0, 8) }}</span>
                        </div>

                        <div>
                            <div class="text-xs text-slate-400 font-bold uppercase">Espèce cible</div>
                            <div class="text-xl font-black text-slate-900 font-outfit mt-0.5">{{ $speciesName }}</div>
                            <div class="text-xs text-slate-500">{{ $sample->species->family }} · {{ $analysisLabel }}</div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                                <div class="text-[11px] text-slate-400 font-bold uppercase">Jeu d'amorces</div>
                                <div class="text-xs font-mono font-bold text-indigo-700 mt-1 truncate">{{ $sample->species->primer_set ?? 'CHD1-STD' }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                                <div class="text-[11px] text-slate-400 font-bold uppercase">Support × Qté</div>
                                <div class="text-xs font-bold text-slate-800 mt-1">{{ $sampleTypeLabel }} ×{{ $sample->quantity }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                                <div class="text-[11px] text-slate-400 font-bold uppercase">Acheminement</div>
                                <div class="text-xs font-bold text-slate-800 mt-1">{{ $deliveryLabel }}</div>
                            </div>
                            <div class="bg-slate-50 p-3.5 rounded-2xl border border-slate-100">
                                <div class="text-[11px] text-slate-400 font-bold uppercase">Accès client</div>
                                <div class="text-xs font-bold mt-1 {{ $sample->client_access_granted ? 'text-emerald-600' : 'text-amber-600' }}">
                                    {{ $sample->client_access_granted ? 'Débloqué' : 'En attente Admin' }}
                                </div>
                            </div>
                        </div>

                        <!-- Breeder Info -->
                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                            <div class="text-[11px] text-slate-400 font-bold uppercase mb-1">Éleveur / Client</div>
                            <div class="text-sm font-bold text-slate-900">{{ $sample->user->name }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $sample->user->email }}
                                @if($sample->user->phone) · {{ $sample->user->phone }} @endif
                                @if($sample->user->breeder_id) · Affixe: {{ $sample->user->breeder_id }} @endif
                            </div>
                        </div>

                        @if($sample->notes)
                            <div class="bg-amber-50 p-4 rounded-2xl border border-amber-200">
                                <div class="text-[11px] text-amber-700 font-bold uppercase mb-1">Note de terrain / Bague</div>
                                <p class="text-xs font-semibold text-amber-950">{{ $sample->notes }}</p>
                            </div>
                        @endif

                        @if($sample->pre_scan_image_path)
                            <div>
                                <div class="text-xs font-bold text-slate-500 uppercase mb-2">Photo client (pré-contrôle)</div>
                                <a href="{{ asset('storage/' . $sample->pre_scan_image_path) }}" target="_blank" class="block rounded-2xl overflow-hidden border border-slate-200">
                                    <img src="{{ asset('storage/' . $sample->pre_scan_image_path) }}" alt="Photo prélèvement client" class="w-full h-48 object-cover hover:scale-105 transition duration-500">
                                </a>
                            </div>
                        @endif

                        <!-- Status Transition Form -->
                        <form action="{{ route('lab.sample.status', $sample->id) }}" method="POST" class="pt-5 border-t border-slate-100 space-y-3">
                            @csrf
                            <label for="status_select" class="block text-xs font-bold text-slate-500 uppercase tracking-wider">Statut logistique</label>
                            <div class="flex gap-2">
                                <select id="status_select" name="status" class="flex-1 border-slate-200 bg-slate-50 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl text-xs font-bold py-3">
                                    <option value="Pending" {{ $sample->status === 'Pending' ? 'selected' : '' }}>En attente (Pending)</option>
                                    <option value="Received" {{ $sample->status === 'Received' ? 'selected' : '' }}>Réceptionné (Received)</option>
                                    <option value="Processing" {{ $sample->status === 'Processing' ? 'selected' : '' }}>En cours PCR (Processing)</option>
                                    <option value="Completed" {{ $sample->status === 'Completed' ? 'selected' : '' }}>Terminé (Completed)</option>
                                </select>
                                <button type="submit" class="bg-slate-900 hover:bg-indigo-600 text-white font-bold text-xs uppercase tracking-wider px-5 rounded-xl transition cursor-pointer">
                                    Mettre à jour
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Real BioScan Compute Gel Analyzer -->
                    <div class="bg-slate-900 rounded-3xl p-6 text-white border border-indigo-500/25 shadow-xl space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-outfit font-bold text-lg">BioScan <span class="text-cyan-400">Compute</span></h3>
                            <span class="px-2.5 py-0.5 rounded-full bg-cyan-500/15 text-cyan-300 text-[11px] font-mono">Canvas Gel Scan</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Déposez une image de gel d'électrophorèse dans la console : le module détecte les bandes de fluorescence et propose un verdict préliminaire.
                        </p>

                        <div x-show="gelAnalyzed" x-cloak class="p-4 rounded-2xl bg-slate-950 border border-white/10 space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Pics détectés</span>
                                <span class="font-mono font-bold text-cyan-300" x-text="gelPeaks + ' bande(s) (' + gelDimensions + ')'"></span>
                            </div>
                            <div class="flex items-center justify-between text-xs">
                                <span class="text-slate-400">Suggestion</span>
                                <span class="font-bold" :class="suggestedSex === 'Female' ? 'text-emerald-400' : 'text-cyan-300'" x-text="suggestedLabel"></span>
                            </div>
                            <button type="button" @click="applySuggestion()"
                                    class="w-full py-2.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider transition cursor-pointer">
                                Appliquer au formulaire
                            </button>
                        </div>

                        <div x-show="!gelAnalyzed" class="p-3.5 rounded-2xl bg-white/5 border border-white/10 text-xs text-slate-300">
                            En attente d'une image de gel pour lancer l'analyse automatique.
                        </div>
                    </div>
                </div>

                <!-- Right Analysis Terminal -->
                <div class="lg:col-span-8">
                    <div class="bg-white shadow-sm rounded-3xl p-6 sm:p-10 border border-slate-200/80">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8 pb-5 border-b border-slate-100">
                            <div>
                                <h3 class="text-2xl font-black font-outfit text-slate-900">Console analytique PCR</h3>
                                <p class="text-xs text-slate-500 mt-1">Validation biologique &amp; signature du certificat officiel</p>
                            </div>
                            <div class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-xl font-mono text-xs font-bold border border-indigo-100 self-start">
                                REF-{{ $sample->id }}-{{ date('Y') }}
                            </div>
                        </div>

                        <form action="{{ route('lab.sample.analyze', $sample->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                            @csrf

                            <!-- Gel Upload + Live Preview -->
                            <div>
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-3">Cliché du gel d'électrophorèse (optionnel)</label>
                                <label for="gel_image" class="block cursor-pointer rounded-2xl border-2 border-dashed border-indigo-200 hover:border-indigo-400 bg-indigo-50/40 hover:bg-indigo-50/70 p-6 text-center transition">
                                    <input id="gel_image" name="gel_image" type="file" class="sr-only" accept="image/*" @change="analyzeGel($event)">
                                    <div class="text-sm font-bold text-slate-900" x-text="gelFileName ? 'Fichier sélectionné : ' + gelFileName : 'Cliquer pour déposer l\'image du gel PCR'"></div>
                                    <div class="text-xs text-slate-500 mt-1">JPG, PNG, WEBP, GIF ou TIFF (max 5 Mo)</div>
                                </label>

                                <!-- Preview of newly picked or existing gel -->
                                <div x-show="gelPreviewUrl" x-cloak class="mt-4">
                                    <p class="text-xs font-bold text-indigo-600 mb-2">Aperçu du gel sélectionné :</p>
                                    <img :src="gelPreviewUrl" alt="Aperçu gel PCR" class="max-h-64 rounded-2xl border border-slate-200">
                                </div>

                                @if(optional($sample->result)->gel_image_path)
                                    <div x-show="!gelPreviewUrl" class="mt-4">
                                        <p class="text-xs font-bold text-emerald-700 mb-2">Cliché de gel déjà enregistré :</p>
                                        <a href="{{ asset('storage/' . $sample->result->gel_image_path) }}" target="_blank" class="inline-block">
                                            <img src="{{ asset('storage/' . $sample->result->gel_image_path) }}" alt="Gel enregistré" class="max-h-56 rounded-2xl border border-slate-200">
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Verdict & Confidence (Avian ZZ/ZW notation) -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="sex_result" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Verdict biologique (Aviaire ZZ / ZW) *</label>
                                    <select id="sex_result" name="sex_result" x-model="sexResult" required
                                            class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl text-sm font-bold py-3.5">
                                        <option value="">Choisir une conclusion...</option>
                                        <option value="Male">♂ MÂLE (ZZ — 1 bande CHD1-Z)</option>
                                        <option value="Female">♀ FEMELLE (ZW — 2 bandes CHD1-Z/W)</option>
                                        <option value="Inconclusive">? NON CONCLUANT (à reprendre)</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="confidence_score" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Indice de confiance (%) *</label>
                                    <input id="confidence_score" type="number" name="confidence_score" min="0" max="100" x-model="confidenceScore" required
                                           class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl text-sm font-bold py-3.5 tabular-nums">
                                </div>

                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Contrôle qualité biochimique *</label>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <label class="flex items-center gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-emerald-400">
                                            <input type="radio" name="quality_check" value="Good" {{ optional($sample->result)->quality_check === 'Good' || !optional($sample->result)->quality_check ? 'checked' : '' }} class="text-emerald-600 focus:ring-emerald-500">
                                            <span class="text-xs font-bold text-slate-800 uppercase">Optimale (Extraction nette)</span>
                                        </label>
                                        <label class="flex items-center gap-3 p-4 rounded-2xl bg-slate-50 border border-slate-200 cursor-pointer hover:border-rose-400">
                                            <input type="radio" name="quality_check" value="Bad" {{ optional($sample->result)->quality_check === 'Bad' ? 'checked' : '' }} class="text-rose-600 focus:ring-rose-500">
                                            <span class="text-xs font-bold text-slate-800 uppercase">Dégradée (ADN insuffisant)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Biologist Comment + 1-click clinical presets -->
                            <div>
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                                    <label for="comment_input" class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Observations du biologiste (visibles sur certificat)</label>
                                    <div class="flex flex-wrap gap-1.5">
                                        <button type="button" @click="setPreset('Male')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-100 text-slate-700 text-[11px] font-bold transition cursor-pointer">Modèle ♂ ZZ</button>
                                        <button type="button" @click="setPreset('Female')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-pink-100 text-slate-700 text-[11px] font-bold transition cursor-pointer">Modèle ♀ ZW</button>
                                        <button type="button" @click="setPreset('Inconclusive')" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-700 text-[11px] font-bold transition cursor-pointer">Modèle Reprise</button>
                                    </div>
                                </div>
                                <textarea id="comment_input" name="comment" rows="4" x-model="comment"
                                          class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-2xl text-sm p-4"
                                          placeholder="Ex: Profil d'amplification PCR net avec jeu d'amorces..."></textarea>
                            </div>

                            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-6 border-t border-slate-100">
                                <p class="text-xs text-slate-500">
                                    La signature passe l'échantillon au statut <strong>Terminé</strong> et enregistre votre nom ({{ Auth::user()->name }}) sur le rapport.
                                </p>
                                <button type="submit" class="bg-indigo-600 hover:bg-slate-900 text-white font-extrabold text-xs uppercase tracking-wider px-8 py-4 rounded-xl shadow-lg transition cursor-pointer shrink-0">
                                    Signer &amp; Valider l'Analyse
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function gelAnalyzer(cfg) {
            return {
                sexResult: cfg.initialSex || '',
                confidenceScore: cfg.initialScore ?? 99,
                comment: cfg.initialComment || '',
                gelFileName: '',
                gelPreviewUrl: '',
                gelAnalyzed: false,
                gelDimensions: '',
                gelPeaks: 0,
                suggestedSex: 'Male',
                suggestedScore: 98,

                get suggestedLabel() {
                    return this.suggestedSex === 'Female'
                        ? '♀ Femelle ZW (' + this.suggestedScore + '%)'
                        : '♂ Mâle ZZ (' + this.suggestedScore + '%)';
                },

                setPreset(type) {
                    if (type === 'Male') {
                        this.sexResult = 'Male';
                        this.confidenceScore = 99;
                        this.comment = 'Amplification PCR réussie (' + cfg.primerSet + ') sur ' + cfg.speciesName + ' : profil homogamétique ZZ (1 bande CHD1-Z nette). Sujet mâle confirmé.';
                    } else if (type === 'Female') {
                        this.sexResult = 'Female';
                        this.confidenceScore = 99;
                        this.comment = 'Amplification PCR réussie (' + cfg.primerSet + ') sur ' + cfg.speciesName + ' : profil hétérogamétique ZW (2 bandes distinctes CHD1-Z et CHD1-W). Sujet femelle confirmé.';
                    } else {
                        this.sexResult = 'Inconclusive';
                        this.confidenceScore = 40;
                        this.comment = 'Extraction ADN insuffisante ou profil ambigu. Un nouveau prélèvement (3 à 4 plumes avec bulbe intact) est recommandé sans frais.';
                    }
                },

                applySuggestion() {
                    if (!this.comment.trim()) {
                        this.setPreset(this.suggestedSex);
                    }
                    this.sexResult = this.suggestedSex;
                    this.confidenceScore = this.suggestedScore;
                },

                analyzeGel(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.gelFileName = file.name;
                    if (this.gelPreviewUrl) URL.revokeObjectURL(this.gelPreviewUrl);
                    this.gelPreviewUrl = URL.createObjectURL(file);

                    const img = new Image();
                    img.onload = () => {
                        this.gelDimensions = img.naturalWidth + '×' + img.naturalHeight;
                        const w = 120;
                        const h = 120;
                        const canvas = document.createElement('canvas');
                        canvas.width = w;
                        canvas.height = h;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, w, h);
                        const data = ctx.getImageData(0, 0, w, h).data;

                        // Compute row-wise luminance profile in center lane
                        const rowMeans = [];
                        let minVal = 255, maxVal = 0;
                        for (let y = 10; y < h - 10; y++) {
                            let sum = 0;
                            for (let x = 25; x < w - 25; x++) {
                                const idx = (y * w + x) * 4;
                                const lum = 0.299 * data[idx] + 0.587 * data[idx + 1] + 0.114 * data[idx + 2];
                                sum += lum;
                            }
                            const avg = sum / (w - 50);
                            rowMeans.push(avg);
                            if (avg < minVal) minVal = avg;
                            if (avg > maxVal) maxVal = avg;
                        }

                        // Count prominent band peaks above dynamic midpoint
                        const threshold = minVal + (maxVal - minVal) * 0.62;
                        let peaks = 0;
                        let inBand = false;
                        for (let i = 1; i < rowMeans.length - 1; i++) {
                            if (rowMeans[i] > threshold && !inBand) {
                                peaks++;
                                inBand = true;
                            } else if (rowMeans[i] < threshold * 0.92) {
                                inBand = false;
                            }
                        }

                        this.gelPeaks = Math.max(1, Math.min(peaks, 4));
                        this.suggestedSex = this.gelPeaks >= 2 ? 'Female' : 'Male';
                        const contrastRatio = Math.min(99, Math.max(85, Math.round(80 + ((maxVal - minVal) / 255) * 20)));
                        this.suggestedScore = contrastRatio;
                        this.gelAnalyzed = true;
                    };
                    img.src = this.gelPreviewUrl;
                }
            };
        }
    </script>
</x-app-layout>

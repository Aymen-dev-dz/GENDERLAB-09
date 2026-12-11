<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    {{ __('Nouvelle Demande d\'Analyse') }}
                </h2>
                <p class="text-slate-300 text-sm mt-1">Configurez votre échantillon, contrôlez la qualité photo et générez votre QR BioTag.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white bg-white/10 hover:bg-white/15 px-4 py-2.5 rounded-xl border border-white/10 transition self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour au tableau de bord
            </a>
        </div>
    </x-slot>

    @php
        $speciesJson = $species->map(fn($s) => [
            'id' => (string) $s->id,
            'name' => $s->name,
            'family' => $s->family,
            'primer' => $s->primer_set ?: 'CHD1 Universel',
        ])->values();
    @endphp

    <div class="py-10 bg-slate-50 min-h-screen"
         x-data="sampleSubmission({
             speciesList: @js($speciesJson),
             unitPrices: @js($unitPrices),
             initialSpeciesId: @js(old('species_id', '')),
             initialCustomSpecies: @js(old('custom_species_name', '')),
             initialAnalysisTypes: @js(old('analysis_types', ['sexage'])),
             initialSampleType: @js(old('sample_type', 'feather')),
             initialQuantity: @js((int) old('quantity', 1)),
             initialDelivery: @js(old('delivery_method', 'courier')),
             initialNotes: @js(old('notes', '')),
             assistantUrl: @js(route('client.assistant')),
             csrfToken: @js(csrf_token())
         })">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Main Multi-step Form -->
                <div class="lg:col-span-8 bg-white overflow-hidden shadow-xl shadow-slate-900/5 rounded-3xl border border-slate-200/80 p-6 sm:p-10">
                    <!-- Progress Stepper -->
                    <div class="mb-10">
                        <div class="overflow-hidden bg-slate-100 h-2 rounded-full w-full">
                            <div class="h-full bg-gradient-to-r from-cyan-500 to-indigo-600 transition-all duration-500 ease-out"
                                 :style="'width: ' + ((step / 3) * 100) + '%'"></div>
                        </div>
                        <div class="grid grid-cols-3 gap-2 mt-4 text-[11px] font-bold uppercase tracking-wider">
                            <button type="button" @click="step = 1"
                                    :class="step >= 1 ? 'text-indigo-700' : 'text-slate-400'"
                                    class="text-left transition cursor-pointer">
                                1. Cible ADN
                            </button>
                            <button type="button" @click="goToStep2()"
                                    :class="step >= 2 ? 'text-indigo-700' : 'text-slate-400'"
                                    class="text-center transition cursor-pointer">
                                2. Contrôle Photo
                            </button>
                            <button type="button" @click="if (validateStep1()) step = 3"
                                    :class="step >= 3 ? 'text-indigo-700' : 'text-slate-400'"
                                    class="text-right transition cursor-pointer">
                                3. Expédition
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('client.store') }}" method="POST" id="submissionForm" enctype="multipart/form-data">
                        @csrf

                        @if($errors->any())
                            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-800">
                                <p class="font-bold uppercase tracking-wider text-xs mb-2">Erreur de validation</p>
                                <ul class="list-disc list-inside text-sm space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Inline Step 1 error banner -->
                        <div x-show="stepError" x-cloak class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900 text-sm font-semibold flex items-center justify-between gap-3">
                            <span x-text="stepError"></span>
                            <button type="button" @click="stepError = ''" class="text-xs underline">Fermer</button>
                        </div>

                        <!-- STEP 1: ESPÈCE, ANALYSE & SUPPORT -->
                        <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="mb-8">
                                <h3 class="text-2xl font-black font-outfit text-slate-900">Cible génétique &amp; prélèvement</h3>
                                <p class="text-slate-500 text-sm mt-1">Ces informations seront associées au QR BioTag et au certificat PDF final.</p>
                            </div>

                            <!-- Analysis Type Cards (Multi-select) -->
                            <div class="mb-7">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Prestations souhaitées *</label>
                                    <span class="text-[11px] font-semibold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-full">Choix multiple possible</span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <label class="cursor-pointer rounded-2xl border-2 p-4 transition-all relative"
                                           :class="analysisTypes.includes('sexage') ? 'border-indigo-600 bg-indigo-50/60 shadow-sm' : 'border-slate-200 bg-slate-50 hover:border-slate-300'">
                                        <input type="checkbox" name="analysis_types[]" value="sexage" x-model="analysisTypes" class="sr-only">
                                        <span class="absolute top-3 right-3 w-5 h-5 rounded-md flex items-center justify-center text-xs font-bold border transition"
                                              :class="analysisTypes.includes('sexage') ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-slate-300 text-transparent'">✓</span>
                                        <div class="text-sm font-black text-slate-900 pr-6">Sexage ADN</div>
                                        <div class="text-xs text-slate-500 mt-0.5">PCR CHD1 (♂ / ♀)</div>
                                        <div class="text-xs font-bold text-indigo-700 mt-2 tabular-nums">8 000 DA / unité</div>
                                    </label>
                                    <label class="cursor-pointer rounded-2xl border-2 p-4 transition-all relative"
                                           :class="analysisTypes.includes('parentage') ? 'border-indigo-600 bg-indigo-50/60 shadow-sm' : 'border-slate-200 bg-slate-50 hover:border-slate-300'">
                                        <input type="checkbox" name="analysis_types[]" value="parentage" x-model="analysisTypes" class="sr-only">
                                        <span class="absolute top-3 right-3 w-5 h-5 rounded-md flex items-center justify-center text-xs font-bold border transition"
                                              :class="analysisTypes.includes('parentage') ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-slate-300 text-transparent'">✓</span>
                                        <div class="text-sm font-black text-slate-900 pr-6">Test de Parenté</div>
                                        <div class="text-xs text-slate-500 mt-0.5">Filiation &amp; lignée</div>
                                        <div class="text-xs font-bold text-indigo-700 mt-2 tabular-nums">10 000 DA / unité</div>
                                    </label>
                                    <label class="cursor-pointer rounded-2xl border-2 p-4 transition-all relative"
                                           :class="analysisTypes.includes('pathogens') ? 'border-indigo-600 bg-indigo-50/60 shadow-sm' : 'border-slate-200 bg-slate-50 hover:border-slate-300'">
                                        <input type="checkbox" name="analysis_types[]" value="pathogens" x-model="analysisTypes" class="sr-only">
                                        <span class="absolute top-3 right-3 w-5 h-5 rounded-md flex items-center justify-center text-xs font-bold border transition"
                                              :class="analysisTypes.includes('pathogens') ? 'bg-indigo-600 border-indigo-600 text-white' : 'bg-white border-slate-300 text-transparent'">✓</span>
                                        <div class="text-sm font-black text-slate-900 pr-6">Bilan Pathogènes</div>
                                        <div class="text-xs text-slate-500 mt-0.5">PBFD, Polyoma, Chlamydia</div>
                                        <div class="text-xs font-bold text-indigo-700 mt-2 tabular-nums">3 500 DA / unité</div>
                                    </label>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <div>
                                    <label for="species_id" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Espèce de l'oiseau *</label>
                                    <select id="species_id" name="species_id" x-model="speciesId" required
                                            class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl py-3.5 text-sm font-medium text-slate-900">
                                        <option value="" disabled>Choisir une espèce...</option>
                                        @foreach($species as $sp)
                                            <option value="{{ $sp->id }}">{{ $sp->name }} ({{ $sp->family }})</option>
                                        @endforeach
                                        <option value="autre">Autre espèce (préciser le nom)</option>
                                    </select>
                                    <p x-show="selectedSpeciesPrimer" x-cloak class="text-xs text-indigo-600 font-semibold mt-1.5">
                                        Jeu d'amorces associé : <span class="font-mono" x-text="selectedSpeciesPrimer"></span>
                                    </p>
                                </div>

                                <div x-show="speciesId === 'autre'" x-cloak>
                                    <label for="custom_species_name" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Nom exact de l'espèce *</label>
                                    <input id="custom_species_name" type="text" name="custom_species_name" x-model="customSpeciesName"
                                           placeholder="Ex: Eclectus roratus, Chardonneret..."
                                           class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl py-3.5 text-sm text-slate-900">
                                </div>

                                <div>
                                    <label for="sample_type" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Support biologique *</label>
                                    <select id="sample_type" name="sample_type" x-model="sampleType" required
                                            class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl py-3.5 text-sm font-medium text-slate-900">
                                        <option value="feather">Plume (extraction bulbe)</option>
                                        <option value="blood">Sang (carte FTA / buvard)</option>
                                        <option value="eggshell">Coquille (membrane interne)</option>
                                    </select>
                                    <p class="text-xs text-slate-500 mt-1.5" x-text="sampleHint"></p>
                                </div>

                                <div>
                                    <label for="quantity" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Quantité d'échantillons / oiseaux *</label>
                                    <input id="quantity" type="number" name="quantity" min="1" max="50" x-model.number="quantity" required
                                           class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl py-3.5 text-sm font-bold text-slate-900 tabular-nums">
                                </div>

                                <div :class="speciesId === 'autre' ? '' : 'md:col-span-2'">
                                    <label for="notes" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">N° de bague / Note d'identification</label>
                                    <input id="notes" type="text" name="notes" x-model="notes"
                                           placeholder="Ex: Bague #DZ-2026-04, couple volière B..."
                                           class="block w-full border-slate-200 bg-slate-50 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 rounded-xl py-3.5 text-sm text-slate-900">
                                </div>
                            </div>

                            <div class="flex justify-end pt-6 border-t border-slate-100">
                                <button type="button" @click="goToStep2()"
                                        class="bg-indigo-600 hover:bg-slate-900 text-white font-bold text-sm py-3.5 px-8 rounded-xl shadow-lg shadow-indigo-600/20 transition inline-flex items-center gap-2 cursor-pointer">
                                    Continuer vers le contrôle photo
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- STEP 2: REAL IMAGE QUALITY ANALYZER -->
                        <div x-show="step === 2" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="mb-8">
                                <h3 class="text-2xl font-black font-outfit text-slate-900">Contrôle visuel du prélèvement</h3>
                                <p class="text-slate-500 text-sm mt-1">Ajoutez une photo de votre prélèvement (optionnel). Notre analyseur mesure la résolution, la luminosité et la netteté en direct.</p>
                            </div>

                            <div class="rounded-3xl bg-slate-900 p-6 sm:p-8 border border-indigo-500/25 text-white">
                                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mb-6">
                                    <div>
                                        <h4 class="font-bold text-lg">Cliché de pré-vérification</h4>
                                        <p class="text-xs text-slate-400 mt-0.5">Formats acceptés : JPG, PNG, WEBP (max 5 Mo)</p>
                                    </div>
                                    <label for="pre_scan_image"
                                           class="cursor-pointer inline-flex items-center gap-2 bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider py-3 px-5 rounded-xl transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        <span x-text="imageFileName || 'Choisir une photo'"></span>
                                        <input type="file" id="pre_scan_image" name="pre_scan_image" class="hidden" accept="image/*" @change="analyzeImage($event)">
                                    </label>
                                </div>

                                <!-- Live Preview & Real Canvas Metrics -->
                                <div x-show="previewUrl" x-cloak class="grid grid-cols-1 md:grid-cols-12 gap-6 items-center bg-slate-950/70 rounded-2xl p-4 border border-white/10">
                                    <div class="md:col-span-5">
                                        <img :src="previewUrl" alt="Aperçu du prélèvement" class="w-full h-48 object-cover rounded-xl border border-white/10">
                                    </div>
                                    <div class="md:col-span-7 space-y-3 text-left">
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs uppercase tracking-wider text-slate-400 font-bold">Diagnostic optique</span>
                                            <span class="px-3 py-1 rounded-full text-xs font-bold"
                                                  :class="imageAnalysis.verdictOk ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30' : 'bg-amber-500/20 text-amber-300 border border-amber-400/30'"
                                                  x-text="imageAnalysis.verdictLabel"></span>
                                        </div>
                                        <div class="grid grid-cols-3 gap-3 text-center tabular-nums">
                                            <div class="bg-white/5 rounded-xl p-2.5 border border-white/10">
                                                <div class="text-[10px] text-slate-400 uppercase">Résolution</div>
                                                <div class="text-xs font-bold text-white mt-1" x-text="imageAnalysis.dimensions"></div>
                                            </div>
                                            <div class="bg-white/5 rounded-xl p-2.5 border border-white/10">
                                                <div class="text-[10px] text-slate-400 uppercase">Luminosité</div>
                                                <div class="text-xs font-bold text-white mt-1" x-text="imageAnalysis.brightness + '%'"></div>
                                            </div>
                                            <div class="bg-white/5 rounded-xl p-2.5 border border-white/10">
                                                <div class="text-[10px] text-slate-400 uppercase">Netteté</div>
                                                <div class="text-xs font-bold text-white mt-1" x-text="imageAnalysis.sharpnessLabel"></div>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-300 leading-relaxed" x-text="imageAnalysis.advice"></p>
                                    </div>
                                </div>

                                <div x-show="!previewUrl" class="py-8 border-2 border-dashed border-white/15 rounded-2xl text-slate-400 text-sm">
                                    Aucune photo sélectionnée. Vous pouvez importer une photo pour vérifier le bulbe/support ou passer directement à l'étape suivante.
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-6 mt-8 border-t border-slate-100">
                                <button type="button" @click="step = 1" class="text-slate-500 hover:text-slate-900 font-bold text-sm transition cursor-pointer">Retour</button>
                                <button type="button" @click="step = 3"
                                        class="bg-indigo-600 hover:bg-slate-900 text-white font-bold text-sm py-3.5 px-8 rounded-xl shadow-lg shadow-indigo-600/20 transition cursor-pointer">
                                    Étape logistique
                                </button>
                            </div>
                        </div>

                        <!-- STEP 3: LOGISTIQUE & RÉCAPITULATIF RÉEL -->
                        <div x-show="step === 3" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0">
                            <div class="mb-8">
                                <h3 class="text-2xl font-black font-outfit text-slate-900">Mode d'acheminement &amp; confirmation</h3>
                                <p class="text-slate-500 text-sm mt-1">Choisissez comment votre échantillon parviendra au laboratoire GenDer Lab.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-8">
                                <label class="relative flex cursor-pointer rounded-2xl border-2 p-6 transition-all"
                                       :class="deliveryType === 'courier' ? 'border-indigo-600 bg-indigo-50/40 shadow-md' : 'border-slate-200 bg-slate-50'">
                                    <input type="radio" name="delivery_method" value="courier" class="sr-only" x-model="deliveryType">
                                    <div>
                                        <div class="text-indigo-600 mb-3">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                        </div>
                                        <div class="text-lg font-black text-slate-900">Envoi Postal / Coursier</div>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">Glissez votre sachet zip sec avec l'étiquette QR imprimée.</p>
                                    </div>
                                </label>

                                <label class="relative flex cursor-pointer rounded-2xl border-2 p-6 transition-all"
                                       :class="deliveryType === 'dropoff' ? 'border-indigo-600 bg-indigo-50/40 shadow-md' : 'border-slate-200 bg-slate-50'">
                                    <input type="radio" name="delivery_method" value="dropoff" class="sr-only" x-model="deliveryType">
                                    <div>
                                        <div class="text-emerald-600 mb-3">
                                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                        </div>
                                        <div class="text-lg font-black text-slate-900">Dépôt direct au Labo</div>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">Remettez directement votre prélèvement au laboratoire en Algérie.</p>
                                    </div>
                                </label>
                            </div>

                            <!-- Real Order Summary before submit -->
                            <div class="rounded-2xl bg-slate-900 text-white p-6 mb-8">
                                <div class="text-xs font-bold uppercase tracking-wider text-cyan-300 mb-4">Récapitulatif de votre demande</div>
                                <dl class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-sm">
                                    <div>
                                        <dt class="text-xs text-slate-400">Espèce</dt>
                                        <dd class="font-bold mt-0.5" x-text="displaySpeciesName"></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-slate-400">Analyse</dt>
                                        <dd class="font-bold mt-0.5" x-text="analysisLabel"></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-slate-400">Support × Qté</dt>
                                        <dd class="font-bold mt-0.5 tabular-nums" x-text="sampleTypeLabel + ' × ' + quantity"></dd>
                                    </div>
                                    <div>
                                        <dt class="text-xs text-slate-400">Total estimé</dt>
                                        <dd class="font-extrabold text-emerald-400 mt-0.5 tabular-nums" x-text="formattedTotal + ' DA'"></dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="flex justify-between items-center pt-6 border-t border-slate-100">
                                <button type="button" @click="step = 2" class="text-slate-500 hover:text-slate-900 font-bold text-sm transition cursor-pointer">Retour</button>
                                <button type="submit"
                                        class="bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-700 hover:to-cyan-700 text-white font-extrabold text-sm py-4 px-8 rounded-xl shadow-xl transition cursor-pointer">
                                    Valider &amp; Générer le QR BioTag
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Right Sidebar: 100% Real Interactive Tools -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Real Live Price Calculator -->
                    <div class="bg-gradient-to-br from-slate-900 to-indigo-950 rounded-3xl p-7 text-white border border-indigo-500/25 shadow-xl">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-bold uppercase tracking-wider text-cyan-300">Estimation en direct</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-[11px] font-mono tabular-nums" x-text="quantity + ' unité(s)'"></span>
                        </div>
                        <div class="text-3xl font-black font-outfit tabular-nums text-white" x-text="formattedTotal + ' DA'"></div>
                        <p class="text-xs text-slate-300 mt-1" x-text="analysisLabel + ' (' + unitPrice.toLocaleString('fr-FR') + ' DA / unité)'"></p>
                        <div class="mt-5 pt-4 border-t border-white/10 space-y-2 text-xs text-slate-300">
                            <div x-show="analysisTypes.includes('sexage')" class="flex justify-between">
                                <span>Sexage ADN (<span x-text="quantity"></span> × 8 000 DA)</span>
                                <span class="font-mono font-bold text-white" x-text="(8000 * Math.max(1, Number(quantity) || 1)).toLocaleString('fr-FR') + ' DA'"></span>
                            </div>
                            <div x-show="analysisTypes.includes('parentage')" class="flex justify-between">
                                <span>Test de Parenté (<span x-text="quantity"></span> × 10 000 DA)</span>
                                <span class="font-mono font-bold text-white" x-text="(10000 * Math.max(1, Number(quantity) || 1)).toLocaleString('fr-FR') + ' DA'"></span>
                            </div>
                            <div x-show="analysisTypes.includes('pathogens')" class="flex justify-between">
                                <span>Bilan Pathogènes (<span x-text="quantity"></span> × 3 500 DA)</span>
                                <span class="font-mono font-bold text-white" x-text="(3500 * Math.max(1, Number(quantity) || 1)).toLocaleString('fr-FR') + ' DA'"></span>
                            </div>
                            <div x-show="!analysisTypes.length" class="text-amber-300 italic">
                                Sélectionnez au moins une prestation pour calculer le total.
                            </div>
                        </div>
                    </div>

                    <!-- Assistant Labo Card (Dark Indigo IA Biologiste style) -->
                    <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 text-white border border-indigo-500/25 shadow-xl relative overflow-hidden">
                        <div class="absolute -top-10 -right-10 w-36 h-36 bg-cyan-500/15 rounded-full blur-2xl pointer-events-none"></div>
                        <div class="relative z-10">
                            <div class="flex items-center gap-3.5 mb-4 pb-4 border-b border-white/10">
                                <div class="w-10 h-10 bg-gradient-to-br from-cyan-400 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shrink-0">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div>
                                    <h4 class="font-black font-outfit text-sm uppercase tracking-tight text-white">Assistant Labo</h4>
                                    <div class="flex items-center gap-1.5 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span class="text-[10px] text-cyan-300 font-bold uppercase tracking-widest">En ligne • IA Biologiste</span>
                                    </div>
                                </div>
                            </div>

                            <div x-ref="chatScroll" class="space-y-2.5 max-h-52 overflow-y-auto mb-4 pr-1">
                                <template x-for="(msg, i) in chatMessages" :key="i">
                                    <div class="p-3 rounded-2xl text-xs leading-relaxed"
                                         :class="msg.role === 'user' ? 'bg-gradient-to-br from-cyan-500 to-indigo-600 text-white ml-6 shadow-md' : 'bg-slate-900/80 text-slate-200 border border-slate-700/80 mr-4'"
                                         x-text="msg.text"></div>
                                </template>
                            </div>

                            <div class="relative flex items-center">
                                <label for="assistant_question" class="sr-only">Poser une question au laboratoire</label>
                                <input id="assistant_question" type="text" x-model="chatDraft" @keydown.enter.prevent="sendQuestion()"
                                       placeholder="Posez votre question..."
                                       class="w-full bg-slate-900/85 border border-slate-700 rounded-xl py-3 pl-4 pr-12 text-xs text-white placeholder:text-slate-400 focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400">
                                <button type="button" @click="sendQuestion()" :disabled="chatLoading"
                                        class="absolute right-1.5 w-8 h-8 bg-white hover:bg-cyan-300 disabled:opacity-50 rounded-lg flex items-center justify-center text-slate-900 transition cursor-pointer">
                                    <svg x-show="!chatLoading" class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                                    <span x-show="chatLoading" x-cloak class="text-[10px] font-bold">...</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Real Interactive Extraction Guide Modal Trigger (replaces fake video card) -->
                    <div class="bg-slate-900 rounded-3xl p-6 text-white border border-white/10">
                        <div class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-3">Protocole visuel</div>
                        <button type="button" @click="guideModal = true"
                                class="w-full relative rounded-2xl overflow-hidden aspect-video bg-slate-950 group text-left cursor-pointer border border-white/10">
                            <img src="{{ asset('images/how_it_works.png') }}" alt="Protocole d'extraction GenDer Lab" class="w-full h-full object-cover opacity-75 group-hover:scale-105 transition duration-500">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-transparent to-transparent"></div>
                            <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between">
                                <span class="text-xs font-bold text-white">Ouvrir le guide illustré (4 étapes)</span>
                                <span class="px-2.5 py-1 rounded-lg bg-cyan-400 text-slate-950 font-bold text-[11px]">Voir</span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Real Illustrated Guide Modal -->
        <div x-show="guideModal" x-cloak @keydown.escape.window="guideModal = false"
             role="dialog" aria-modal="true" aria-label="Guide visuel du prélèvement"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
            <div @click.outside="guideModal = false" class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-outfit font-bold text-xl text-slate-900">Guide visuel : préparer votre prélèvement</h3>
                    <button type="button" @click="guideModal = false" class="text-slate-400 hover:text-slate-700 p-1 rounded-lg">✕</button>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-indigo-700 mb-1">1. Plumes (3–4 unités)</div>
                        <p class="text-slate-600 text-xs">Arrachez délicatement sur le bréchet avec le bulbe intact. Ne jamais couper aux ciseaux.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-indigo-700 mb-1">2. Sang / Coquille</div>
                        <p class="text-slate-600 text-xs">1–2 gouttes séchées 10 min sur papier buvard, ou coquille avec membrane interne sèche.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-indigo-700 mb-1">3. Contrôle photo</div>
                        <p class="text-slate-600 text-xs">Prenez une photo nette à la lumière du jour pour vérifier que la racine est bien visible.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div class="font-bold text-indigo-700 mb-1">4. Étiquette QR BioTag</div>
                        <p class="text-slate-600 text-xs">Imprimez le QR généré après validation et joignez-le au sachet zip individuel.</p>
                    </div>
                </div>
                <div class="mt-6 flex justify-between items-center">
                    <a href="{{ route('client.instructions') }}" class="text-xs font-bold text-indigo-600 hover:underline">Ouvrir la page complète des protocoles →</a>
                    <button type="button" @click="guideModal = false" class="px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold cursor-pointer">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function sampleSubmission(config) {
            return {
                step: 1,
                stepError: '',
                guideModal: false,
                speciesList: config.speciesList || [],
                unitPrices: config.unitPrices || { sexage: 8000, pathogens: 3500, parentage: 10000 },
                speciesId: config.initialSpeciesId || '',
                customSpeciesName: config.initialCustomSpecies || '',
                analysisTypes: Array.isArray(config.initialAnalysisTypes) && config.initialAnalysisTypes.length ? config.initialAnalysisTypes : ['sexage'],
                sampleType: config.initialSampleType || 'feather',
                quantity: Math.max(1, Number(config.initialQuantity || 1)),
                deliveryType: config.initialDelivery || 'courier',
                notes: config.initialNotes || '',
                previewUrl: '',
                imageFileName: '',
                imageAnalysis: {
                    dimensions: '-',
                    brightness: 0,
                    sharpnessLabel: '-',
                    verdictOk: true,
                    verdictLabel: '-',
                    advice: ''
                },
                chatDraft: '',
                chatLoading: false,
                chatMessages: [
                    { role: 'assistant', text: 'Posez-moi une question sur une espèce, le protocole de prélèvement, les tarifs ou le suivi de vos analyses.' }
                ],

                get selectedSpeciesObj() {
                    return this.speciesList.find(s => s.id === String(this.speciesId)) || null;
                },
                get selectedSpeciesPrimer() {
                    return this.selectedSpeciesObj ? this.selectedSpeciesObj.primer : '';
                },
                get displaySpeciesName() {
                    if (this.speciesId === 'autre') return this.customSpeciesName.trim() || 'Autre espèce';
                    return this.selectedSpeciesObj ? this.selectedSpeciesObj.name : 'Non sélectionnée';
                },
                get analysisLabel() {
                    const labels = {
                        sexage: 'Sexage ADN (PCR)',
                        parentage: 'Test de Parenté',
                        pathogens: 'Bilan Pathogènes (PCR)'
                    };
                    if (!this.analysisTypes.length) return 'Aucune prestation';
                    return this.analysisTypes.map(t => labels[t] || t).join(' + ');
                },
                get sampleTypeLabel() {
                    return {
                        feather: 'Plume',
                        blood: 'Sang',
                        eggshell: 'Coquille'
                    }[this.sampleType] || 'Plume';
                },
                get sampleHint() {
                    return {
                        feather: '3 à 4 plumes pectorales arrachées avec bulbe intact.',
                        blood: '1 à 2 gouttes séchées 10 min sur papier buvard / FTA.',
                        eggshell: 'Fragment sec contenant la membrane interne après éclosion.'
                    }[this.sampleType] || '';
                },
                get unitPrice() {
                    return this.analysisTypes.reduce((sum, t) => sum + (Number(this.unitPrices[t]) || 0), 0);
                },
                get formattedTotal() {
                    const qty = Math.max(1, Number(this.quantity) || 1);
                    return (this.unitPrice * qty).toLocaleString('fr-FR');
                },

                validateStep1() {
                    if (!this.analysisTypes.length) {
                        this.stepError = 'Veuillez sélectionner au moins une prestation (Sexage, Parenté ou Pathogènes).';
                        return false;
                    }
                    if (!this.speciesId) {
                        this.stepError = 'Veuillez sélectionner une espèce avant de continuer.';
                        return false;
                    }
                    if (this.speciesId === 'autre' && !this.customSpeciesName.trim()) {
                        this.stepError = 'Veuillez saisir le nom de l\'espèce non listée.';
                        return false;
                    }
                    if (!this.quantity || Number(this.quantity) < 1) {
                        this.stepError = 'La quantité doit être d\'au moins 1 unité.';
                        return false;
                    }
                    this.stepError = '';
                    return true;
                },
                goToStep2() {
                    if (this.validateStep1()) {
                        this.step = 2;
                    }
                },

                analyzeImage(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.imageFileName = file.name;
                    if (this.previewUrl) URL.revokeObjectURL(this.previewUrl);
                    this.previewUrl = URL.createObjectURL(file);

                    const img = new Image();
                    img.onload = () => {
                        const w = img.naturalWidth;
                        const h = img.naturalHeight;
                        const sampleW = 160;
                        const sampleH = Math.max(80, Math.round((h / w) * sampleW));
                        const canvas = document.createElement('canvas');
                        canvas.width = sampleW;
                        canvas.height = sampleH;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0, sampleW, sampleH);
                        const data = ctx.getImageData(0, 0, sampleW, sampleH).data;

                        let lumSum = 0;
                        const grays = new Float32Array(sampleW * sampleH);
                        for (let i = 0, p = 0; i < data.length; i += 4, p++) {
                            const g = 0.299 * data[i] + 0.587 * data[i + 1] + 0.114 * data[i + 2];
                            grays[p] = g;
                            lumSum += g;
                        }
                        const avgLum = lumSum / grays.length;
                        const brightnessPct = Math.round((avgLum / 255) * 100);

                        // Edge gradient energy for sharpness estimation
                        let edgeSum = 0;
                        for (let y = 1; y < sampleH - 1; y++) {
                            for (let x = 1; x < sampleW - 1; x++) {
                                const idx = y * sampleW + x;
                                const dx = Math.abs(grays[idx + 1] - grays[idx - 1]);
                                const dy = Math.abs(grays[idx + sampleW] - grays[idx - sampleW]);
                                edgeSum += dx + dy;
                            }
                        }
                        const avgEdge = edgeSum / ((sampleW - 2) * (sampleH - 2));
                        const sharpOk = avgEdge >= 16;
                        const resOk = w >= 400 && h >= 400;
                        const lightOk = brightnessPct >= 20 && brightnessPct <= 90;
                        const ok = sharpOk && resOk && lightOk;

                        let advice = 'Cliché net et bien exposé : le biologiste pourra vérifier la viabilité du support dès réception.';
                        if (!resOk) advice = 'Résolution faible (< 400 px). Rapprochez l\'appareil pour mieux distinguer le bulbe ou la membrane.';
                        else if (!lightOk) advice = brightnessPct < 20 ? 'Image trop sombre : utilisez une lumière naturelle indirecte.' : 'Image surexposée : évitez le flash direct sur le sachet.';
                        else if (!sharpOk) advice = 'Image légèrement floue : stabilisez le téléphone et faites la mise au point sur le prélèvement.';

                        this.imageAnalysis = {
                            dimensions: w + '×' + h,
                            brightness: brightnessPct,
                            sharpnessLabel: avgEdge >= 28 ? 'Haute' : (sharpOk ? 'Correcte' : 'Faible'),
                            verdictOk: ok,
                            verdictLabel: ok ? 'Cliché conforme' : 'À améliorer',
                            advice
                        };
                    };
                    img.src = this.previewUrl;
                },

                async sendQuestion() {
                    const q = this.chatDraft.trim();
                    if (!q || this.chatLoading) return;
                    this.chatMessages.push({ role: 'user', text: q });
                    this.chatDraft = '';
                    this.chatLoading = true;
                    try {
                        const res = await fetch(config.assistantUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': config.csrfToken
                            },
                            body: JSON.stringify({ question: q })
                        });
                        const data = await res.json();
                        this.chatMessages.push({
                            role: 'assistant',
                            text: data.reply || 'Réponse indisponible pour le moment.'
                        });
                    } catch (e) {
                        this.chatMessages.push({
                            role: 'assistant',
                            text: 'Erreur de connexion au serveur. Réessayez dans un instant.'
                        });
                    } finally {
                        this.chatLoading = false;
                        this.$nextTick(() => {
                            if (this.$refs.chatScroll) {
                                this.$refs.chatScroll.scrollTop = this.$refs.chatScroll.scrollHeight;
                            }
                        });
                    }
                }
            };
        }
    </script>
</x-app-layout>

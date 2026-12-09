<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    {{ __('Espace Client GenDer Lab') }}
                </h2>
                <p class="text-slate-300 text-sm mt-1">Suivez vos analyses ADN en temps réel et gérez vos certificats officiels.</p>
            </div>
            <a href="{{ route('client.submit') }}" class="inline-flex items-center gap-2 bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-xl shadow-lg transition self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                Nouvelle analyse
            </a>
        </div>
    </x-slot>

    @php
        $totalCount = $samples->count();
        $pendingCount = $samples->where('status', 'Pending')->count();
        $receivedCount = $samples->where('status', 'Received')->count();
        $processingCount = $samples->where('status', 'Processing')->count();
        $completedCount = $samples->where('status', 'Completed')->count();

        $completedMales = $samples->filter(fn($s) => $s->status === 'Completed' && $s->client_access_granted && optional($s->result)->sex_result === 'Male')->values();
        $completedFemales = $samples->filter(fn($s) => $s->status === 'Completed' && $s->client_access_granted && optional($s->result)->sex_result === 'Female')->values();

        $malesJson = $completedMales->map(fn($s) => [
            'id' => $s->id,
            'species_id' => $s->species_id,
            'species' => $s->custom_species_name ?: ($s->species->name ?? 'Espèce'),
            'notes' => $s->notes ?: ('Échantillon #' . $s->id),
        ]);
        $femalesJson = $completedFemales->map(fn($s) => [
            'id' => $s->id,
            'species_id' => $s->species_id,
            'species' => $s->custom_species_name ?: ($s->species->name ?? 'Espèce'),
            'notes' => $s->notes ?: ('Échantillon #' . $s->id),
        ]);
    @endphp

    <div class="py-10 bg-slate-50 min-h-screen"
         x-data="{
             search: '',
             statusFilter: 'all',
             qrLookup: '',
             males: @js($malesJson),
             females: @js($femalesJson),
             selectedMaleId: '',
             selectedFemaleId: '',
             matches(id, species, notes, status) {
                 const sOk = this.statusFilter === 'all' || status === this.statusFilter;
                 const q = this.search.trim().toLowerCase();
                 if (!q) return sOk;
                 const hay = ('#' + String(id) + ' ' + species + ' ' + notes).toLowerCase();
                 return sOk && hay.includes(q);
             },
             get pairingResult() {
                 if (!this.selectedMaleId || !this.selectedFemaleId) return null;
                 const m = this.males.find(x => String(x.id) === String(this.selectedMaleId));
                 const f = this.females.find(x => String(x.id) === String(this.selectedFemaleId));
                 if (!m || !f) return null;
                 if (m.species_id === f.species_id && m.species.toLowerCase() === f.species.toLowerCase()) {
                     return { ok: true, title: 'Couple compatible (' + m.species + ')', text: 'Mâle #' + m.id + ' (ZZ) et Femelle #' + f.id + ' (ZW) appartiennent à la même espèce certifiée.' };
                 }
                 return { ok: false, title: 'Espèces différentes', text: m.species + ' ≠ ' + f.species + ' — vérifiez la compatibilité taxonomique avant accouplement.' };
             },
             goVerifyQr() {
                 const code = this.qrLookup.trim();
                 if (!code) return;
                 window.location.href = '/verify/' + encodeURIComponent(code);
             }
         }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-6 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-6 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <span class="font-bold text-sm">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Real KPI Row -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 tabular-nums">
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total analyses</div>
                    <div class="text-3xl font-black font-outfit text-slate-900 mt-1">{{ $totalCount }}</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">En attente / Reçus</div>
                    <div class="text-3xl font-black font-outfit text-sky-600 mt-1">{{ $pendingCount + $receivedCount }}</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">En cours PCR</div>
                    <div class="text-3xl font-black font-outfit text-amber-600 mt-1">{{ $processingCount }}</div>
                </div>
                <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Certifiés</div>
                    <div class="text-3xl font-black font-outfit text-emerald-600 mt-1">{{ $completedCount }}</div>
                </div>
            </div>

            <!-- Real Breeder Profile Completion Banner -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-6 w-full md:w-auto">
                    <div class="relative w-20 h-20 shrink-0">
                        <svg class="w-full h-full transform -rotate-90" viewBox="0 0 96 96">
                            <circle cx="48" cy="48" r="40" stroke="currentColor" stroke-width="8" fill="transparent" class="text-slate-100" />
                            <circle cx="48" cy="48" r="40" stroke="currentColor" stroke-width="8" fill="transparent" stroke-dasharray="251.2" stroke-dashoffset="{{ 251.2 - (251.2 * $profile_progress / 100) }}" class="text-indigo-600 transition-all duration-700" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-base font-black text-slate-900 font-outfit tabular-nums">
                            {{ $profile_progress }}%
                        </div>
                    </div>
                    <div>
                        <h3 class="font-black text-slate-900 text-lg font-outfit">Profil Éleveur</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            @if($profile_progress < 100)
                                Renseignez votre téléphone, adresse et affixe éleveur pour des rapports certifiés complets.
                            @else
                                {{ Auth::user()->breeder_id }} · {{ Auth::user()->phone }} · {{ Auth::user()->address }}
                            @endif
                        </p>
                    </div>
                </div>

                @if($profile_progress < 100)
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-indigo-600 hover:bg-slate-900 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition shadow-md shrink-0">
                        Compléter mon profil
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 text-emerald-700 bg-emerald-50 hover:bg-emerald-100 px-5 py-3 rounded-xl font-bold text-xs uppercase tracking-wider border border-emerald-200 transition shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Profil complet
                    </a>
                @endif
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Samples Table & Filters -->
                <div class="lg:col-span-8 space-y-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex flex-wrap gap-1.5 bg-white p-1.5 rounded-2xl border border-slate-200/80">
                            <button type="button" @click="statusFilter = 'all'"
                                    :class="statusFilter === 'all' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                                Tous ({{ $totalCount }})
                            </button>
                            <button type="button" @click="statusFilter = 'Pending'"
                                    :class="statusFilter === 'Pending' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                                En attente ({{ $pendingCount }})
                            </button>
                            <button type="button" @click="statusFilter = 'Received'"
                                    :class="statusFilter === 'Received' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                                Reçus ({{ $receivedCount }})
                            </button>
                            <button type="button" @click="statusFilter = 'Processing'"
                                    :class="statusFilter === 'Processing' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                                PCR ({{ $processingCount }})
                            </button>
                            <button type="button" @click="statusFilter = 'Completed'"
                                    :class="statusFilter === 'Completed' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-100'"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition cursor-pointer">
                                Certifiés ({{ $completedCount }})
                            </button>
                        </div>

                        <div class="relative w-full sm:w-64">
                            <label for="sampleSearch" class="sr-only">Rechercher par ID, espèce ou note</label>
                            <svg class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="search" id="sampleSearch" x-model="search" placeholder="Bio-ID, espèce, bague..."
                                   class="block w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                        </div>
                    </div>

                    @if($samples->count() > 0)
                        <!-- Desktop Table -->
                        <div class="hidden md:block bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-200/80">
                            <table class="min-w-full">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100">
                                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Bio-ID</th>
                                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Espèce &amp; Analyse</th>
                                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Support</th>
                                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                                        <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Résultat</th>
                                        <th class="px-6 py-4 text-right text-[11px] font-bold text-slate-500 uppercase tracking-wider">Dossier</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($samples as $sample)
                                        @php
                                            $speciesDisplay = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce');
                                            $sampleTypeLabel = match($sample->sample_type) {
                                                'feather' => 'Plume',
                                                'blood' => 'Sang',
                                                'eggshell' => 'Coquille',
                                                default => ucfirst($sample->sample_type),
                                            };
                                            $sampleTypeClass = match($sample->sample_type) {
                                                'feather' => 'bg-sky-50 text-sky-700 border-sky-200',
                                                'blood' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                'eggshell' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                                            };
                                            [$statusClass, $dotClass, $statusLabel] = match($sample->status) {
                                                'Received' => ['bg-blue-50 text-blue-700 border-blue-200', 'bg-blue-500', 'Reçu'],
                                                'Processing' => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500', 'En PCR'],
                                                'Completed' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'Certifié'],
                                                default => ['bg-slate-100 text-slate-700 border-slate-200', 'bg-slate-400', 'En attente'],
                                            };
                                            $analysisName = match($sample->analysis_type ?? 'sexage') {
                                                'pathogens' => 'Pathogènes PCR',
                                                'parentage' => 'Test Parenté',
                                                default => 'Sexage ADN',
                                            };
                                        @endphp
                                        <tr x-show="matches(@js($sample->id), @js($speciesDisplay), @js($sample->notes ?? ''), @js($sample->status))"
                                            class="hover:bg-slate-50/70 transition group">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-xs font-black text-indigo-600 font-mono bg-indigo-50 px-2.5 py-1 rounded-lg inline-flex border border-indigo-100">#{{ $sample->id }}</div>
                                                <div class="text-[11px] text-slate-400 mt-1 tabular-nums">{{ $sample->created_at->format('d/m/Y') }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-bold text-slate-900 font-outfit">{{ $speciesDisplay }}</div>
                                                <div class="text-xs text-slate-500 mt-0.5">
                                                    {{ $analysisName }}
                                                    @if($sample->notes)
                                                        · <span class="text-slate-400">{{ \Illuminate\Support\Str::limit($sample->notes, 28) }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-2.5 py-1 inline-flex text-xs font-bold rounded-lg border {{ $sampleTypeClass }}">
                                                    {{ $sampleTypeLabel }} (×{{ $sample->quantity }})
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="px-3 py-1 inline-flex items-center gap-1.5 text-xs font-bold rounded-xl border {{ $statusClass }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></span>
                                                    {{ $statusLabel }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-bold">
                                                @if($sample->status === 'Completed' && $sample->result && $sample->client_access_granted)
                                                    @if($sample->result->sex_result === 'Male')
                                                        <span class="text-indigo-600">♂ Mâle</span>
                                                    @elseif($sample->result->sex_result === 'Female')
                                                        <span class="text-pink-600">♀ Femelle</span>
                                                    @else
                                                        <span class="text-slate-600">Non concluant</span>
                                                    @endif
                                                @elseif($sample->status === 'Completed' && !$sample->client_access_granted)
                                                    <span class="text-xs text-amber-600">En attente validation</span>
                                                @else
                                                    <span class="text-slate-300">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                                <a href="{{ route('client.sample.show', $sample->id) }}"
                                                   class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold bg-slate-100 hover:bg-indigo-600 text-slate-700 hover:text-white transition">
                                                    Ouvrir
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Mobile Cards -->
                        <div class="md:hidden space-y-4">
                            @foreach($samples as $sample)
                                @php
                                    $speciesDisplay = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce');
                                    $sampleTypeLabel = match($sample->sample_type) {
                                        'feather' => 'Plume',
                                        'blood' => 'Sang',
                                        'eggshell' => 'Coquille',
                                        default => ucfirst($sample->sample_type),
                                    };
                                    [$statusClass, $dotClass, $statusLabel] = match($sample->status) {
                                        'Received' => ['bg-blue-50 text-blue-700 border-blue-200', 'bg-blue-500', 'Reçu'],
                                        'Processing' => ['bg-amber-50 text-amber-700 border-amber-200', 'bg-amber-500', 'En PCR'],
                                        'Completed' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'bg-emerald-500', 'Certifié'],
                                        default => ['bg-slate-100 text-slate-700 border-slate-200', 'bg-slate-400', 'En attente'],
                                    };
                                @endphp
                                <div x-show="matches(@js($sample->id), @js($speciesDisplay), @js($sample->notes ?? ''), @js($sample->status))"
                                     class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm space-y-4">
                                    <div class="flex justify-between items-start gap-3">
                                        <div>
                                            <div class="text-xs font-mono text-indigo-600 font-bold">#{{ $sample->id }} · {{ $sample->created_at->format('d/m/Y') }}</div>
                                            <h4 class="font-bold text-slate-900 text-lg font-outfit mt-1">{{ $speciesDisplay }}</h4>
                                            <div class="text-xs text-slate-500">{{ $sampleTypeLabel }} ×{{ $sample->quantity }}</div>
                                        </div>
                                        <span class="px-3 py-1 text-xs font-bold rounded-xl border {{ $statusClass }}">{{ $statusLabel }}</span>
                                    </div>
                                    <a href="{{ route('client.sample.show', $sample->id) }}" class="block w-full bg-slate-900 text-white text-center py-3 rounded-xl font-bold text-xs uppercase tracking-wider">
                                        Voir le dossier
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="bg-white p-14 rounded-3xl text-center border-2 border-dashed border-slate-200">
                            <h4 class="text-xl font-black text-slate-900 font-outfit">Aucune analyse enregistrée</h4>
                            <p class="text-slate-500 text-sm mt-2">Soumettez votre premier échantillon pour obtenir votre QR BioTag.</p>
                            <a href="{{ route('client.submit') }}" class="inline-flex items-center gap-2 mt-6 bg-indigo-600 hover:bg-slate-900 text-white font-bold text-xs uppercase tracking-wider px-6 py-3.5 rounded-xl transition">
                                Soumettre un échantillon
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Right Real Functional Tools -->
                <div class="lg:col-span-4 space-y-6">

                    <!-- Real Breeding / Pairing Compatibility Checker from User's Sexed Birds -->
                    <div class="bg-slate-900 rounded-3xl p-6 sm:p-7 text-white border border-white/10 shadow-xl">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="font-outfit font-bold text-lg">Planificateur de Couples</h3>
                            <span class="text-[11px] font-mono text-cyan-300 tabular-nums">{{ $completedMales->count() }}♂ / {{ $completedFemales->count() }}♀</span>
                        </div>
                        <p class="text-xs text-slate-400 leading-relaxed mb-5">
                            Vérifiez la compatibilité à partir de vos oiseaux déjà sexés et certifiés.
                        </p>

                        @if($completedMales->count() > 0 && $completedFemales->count() > 0)
                            <div class="space-y-3">
                                <div>
                                    <label for="male_select" class="block text-[11px] font-bold text-cyan-300 uppercase tracking-wider mb-1">Mâle certifié (♂)</label>
                                    <select id="male_select" x-model="selectedMaleId" class="w-full bg-slate-950 border border-white/15 rounded-xl py-2.5 text-xs text-white">
                                        <option value="">Choisir un mâle...</option>
                                        <template x-for="m in males" :key="m.id">
                                            <option :value="m.id" x-text="'#' + m.id + ' · ' + m.species + ' (' + m.notes + ')'"></option>
                                        </template>
                                    </select>
                                </div>
                                <div>
                                    <label for="female_select" class="block text-[11px] font-bold text-emerald-300 uppercase tracking-wider mb-1">Femelle certifiée (♀)</label>
                                    <select id="female_select" x-model="selectedFemaleId" class="w-full bg-slate-950 border border-white/15 rounded-xl py-2.5 text-xs text-white">
                                        <option value="">Choisir une femelle...</option>
                                        <template x-for="f in females" :key="f.id">
                                            <option :value="f.id" x-text="'#' + f.id + ' · ' + f.species + ' (' + f.notes + ')'"></option>
                                        </template>
                                    </select>
                                </div>
                                <div x-show="pairingResult" x-cloak class="p-3.5 rounded-2xl border text-xs leading-relaxed"
                                     :class="pairingResult?.ok ? 'bg-emerald-500/15 border-emerald-400/30 text-emerald-200' : 'bg-amber-500/15 border-amber-400/30 text-amber-200'">
                                    <div class="font-bold mb-1" x-text="pairingResult?.title"></div>
                                    <div x-text="pairingResult?.text"></div>
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-xs text-slate-300">
                                Il vous faut au moins 1 mâle (♂) et 1 femelle (♀) certifiés et débloqués pour tester un appariement.
                            </div>
                        @endif
                    </div>

                    <!-- Real Public QR Verification Lookup -->
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm">
                        <h4 class="font-outfit font-bold text-slate-900 text-base mb-2">Vérifier un certificat QR</h4>
                        <p class="text-xs text-slate-500 mb-4">Saisissez un code QR (ex: <span class="font-mono text-indigo-600">DEMO-ARA-999</span>) pour ouvrir la page d'authentification.</p>
                        <form @submit.prevent="goVerifyQr()" class="flex gap-2">
                            <label for="qr_lookup" class="sr-only">Code QR</label>
                            <input id="qr_lookup" type="text" x-model="qrLookup" placeholder="Code QR..."
                                   class="flex-1 bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs font-mono text-slate-900">
                            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-xs font-bold transition cursor-pointer">
                                Vérifier
                            </button>
                        </form>
                    </div>

                    <!-- Protocol Guide Link -->
                    <a href="{{ route('client.instructions') }}" class="block bg-white p-6 rounded-3xl shadow-sm border border-slate-200/80 hover:border-indigo-300 transition group">
                        <div class="flex items-center gap-4">
                            <div class="bg-indigo-50 p-3.5 rounded-2xl text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 font-outfit">Protocoles &amp; Assistant</h4>
                                <p class="text-xs text-slate-500 mt-0.5">Guide complet de prélèvement</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

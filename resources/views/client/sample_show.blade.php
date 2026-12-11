<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    Échantillon <span class="bg-cyan-400/20 text-cyan-300 border border-cyan-400/30 px-3 py-1 rounded-lg font-mono text-2xl">#{{ $sample->id }}</span>
                </h2>
                <p class="text-slate-300 text-sm mt-1">Suivi complet du prélèvement et certificat moléculaire.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white bg-white/10 hover:bg-white/15 px-4 py-2.5 rounded-xl border border-white/10 transition self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour au tableau de bord
            </a>
        </div>
    </x-slot>

    @php
        $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce');
        $analysisLabel = match($sample->analysis_type ?? 'sexage') {
            'pathogens' => 'Bilan Pathogènes (PCR)',
            'parentage' => 'Test de Parenté',
            default => 'Sexage ADN (PCR)',
        };
        $sampleTypeLabel = match($sample->sample_type) {
            'feather' => 'Plume',
            'blood' => 'Sang',
            'eggshell' => 'Coquille',
            default => ucfirst($sample->sample_type),
        };
        $deliveryLabel = match($sample->delivery_method ?? 'courier') {
            'dropoff' => 'Dépôt direct au laboratoire',
            default => 'Envoi postal / coursier',
        };
        [$statusClass, $statusLabel] = match($sample->status) {
            'Received' => ['bg-blue-600 text-white', 'Réceptionné'],
            'Processing' => ['bg-amber-500 text-slate-950', 'En cours PCR'],
            'Completed' => ['bg-emerald-600 text-white', 'Certifié'],
            default => ['bg-slate-700 text-white', 'En attente'],
        };
        $verifyUrl = route('verify.qr', $sample->qr_code);
    @endphp

    <div class="py-10 bg-slate-50 min-h-screen"
         x-data="{
             copiedQr: false,
             copiedUrl: false,
             copyText(text, type) {
                 navigator.clipboard?.writeText(text);
                 if (type === 'qr') { this.copiedQr = true; setTimeout(() => this.copiedQr = false, 2000); }
                 if (type === 'url') { this.copiedUrl = true; setTimeout(() => this.copiedUrl = false, 2000); }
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
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-6 py-4 rounded-2xl shadow-sm font-bold text-sm">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Data Column -->
                <div class="lg:col-span-8 space-y-8">
                    <!-- Journey Timeline -->
                    <div class="bg-white shadow-sm rounded-3xl p-6 sm:p-8 border border-slate-200/80">
                        <h3 class="text-xl font-black font-outfit text-slate-900 mb-8">Avancement de l'analyse</h3>

                        <div class="relative">
                            <div class="absolute top-6 left-10 right-10 h-0.5 bg-slate-100 hidden md:block"></div>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 relative z-10 text-center">
                                @php
                                    $steps = [
                                        ['id' => 'Pending', 'label' => 'Enregistré', 'icon' => 'M12 4v16m8-8H4'],
                                        ['id' => 'Received', 'label' => 'Réceptionné', 'icon' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'],
                                        ['id' => 'Processing', 'label' => 'PCR Labo', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                                        ['id' => 'Completed', 'label' => 'Certifié', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z']
                                    ];
                                    $currentIndex = 0;
                                    foreach($steps as $idx => $s) { if($s['id'] == $sample->status) $currentIndex = $idx; }
                                @endphp

                                @foreach($steps as $idx => $step)
                                    @php
                                        $isPast = $idx <= $currentIndex;
                                        $isCurrent = $idx == $currentIndex;
                                    @endphp
                                    <div class="flex flex-col items-center">
                                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-all {{ $isPast ? ($isCurrent ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30 ring-4 ring-indigo-100' : 'bg-indigo-100 text-indigo-700 border border-indigo-200') : 'bg-slate-100 text-slate-400' }}">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $step['icon'] }}"/></svg>
                                        </div>
                                        <p class="mt-3 text-xs font-bold {{ $isPast ? 'text-slate-900' : 'text-slate-400' }}">{{ $step['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Technical Spec Box -->
                    <div class="bg-white shadow-sm rounded-3xl p-6 sm:p-8 border border-slate-200/80 space-y-6">
                        <div class="flex items-center justify-between">
                            <h3 class="text-sm font-bold uppercase tracking-wider text-slate-500">Détails de la demande</h3>
                            <span class="px-3 py-1 text-xs font-bold rounded-lg {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase">Espèce</p>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ $speciesName }}</p>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase">Type d'analyse</p>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ $analysisLabel }}</p>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase">Support × Qté</p>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ $sampleTypeLabel }} ×{{ $sample->quantity }}</p>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase">Acheminement</p>
                                <p class="text-sm font-bold text-slate-900 mt-1">{{ $deliveryLabel }}</p>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase">Date</p>
                                <p class="text-sm font-bold text-slate-900 mt-1 tabular-nums">{{ $sample->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase">Montant estimé</p>
                                <p class="text-sm font-bold text-indigo-700 mt-1 tabular-nums">
                                    {{ $sample->estimated_price ? number_format($sample->estimated_price, 0, ',', ' ') . ' DA' : '8 000 DA' }}
                                </p>
                            </div>
                        </div>

                        @if($sample->notes)
                            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100">
                                <p class="text-[11px] text-slate-400 font-bold uppercase mb-1">Note d'identification / Bague</p>
                                <p class="text-sm text-slate-700">{{ $sample->notes }}</p>
                            </div>
                        @endif

                        @if($sample->pre_scan_image_path)
                            <div>
                                <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Photo de pré-contrôle envoyée</p>
                                <img src="{{ asset('storage/' . $sample->pre_scan_image_path) }}" alt="Photo pré-contrôle échantillon"
                                     class="w-full max-w-sm h-56 object-cover rounded-2xl border border-slate-200">
                            </div>
                        @endif
                    </div>

                    <!-- Result Section -->
                    <div class="bg-white shadow-sm rounded-3xl p-6 sm:p-10 border border-slate-200/80">
                        <div class="flex items-center justify-between mb-8">
                            <h3 class="text-xl font-black font-outfit text-slate-900">Verdict moléculaire</h3>
                            @if($sample->status === 'Pending')
                                <form action="{{ route('client.sample.destroy', $sample->id) }}" method="POST"
                                      onsubmit="return confirm('Confirmer l\'annulation de cette demande en attente ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-bold text-rose-600 hover:text-rose-800 bg-rose-50 hover:bg-rose-100 px-4 py-2 rounded-xl border border-rose-200 transition cursor-pointer">
                                        Annuler la demande
                                    </button>
                                </form>
                            @endif
                        </div>

                        @if($sample->status === 'Completed' && $sample->result)
                            @if($sample->client_access_granted)
                                <div class="text-center py-6">
                                    <div class="inline-flex w-28 h-28 rounded-full items-center justify-center text-white text-5xl font-black mb-6 shadow-xl {{ $sample->result->sex_result === 'Male' ? 'bg-indigo-600' : ($sample->result->sex_result === 'Female' ? 'bg-pink-500' : 'bg-slate-700') }}">
                                        {{ $sample->result->sex_result === 'Male' ? '♂' : ($sample->result->sex_result === 'Female' ? '♀' : '?') }}
                                    </div>

                                    <h4 class="text-4xl font-black font-outfit {{ $sample->result->sex_result === 'Male' ? 'text-indigo-600' : ($sample->result->sex_result === 'Female' ? 'text-pink-600' : 'text-slate-800') }}">
                                        {{ $sample->result->sex_result === 'Male' ? 'MÂLE' : ($sample->result->sex_result === 'Female' ? 'FEMELLE' : 'NON CONCLUANT') }}
                                    </h4>

                                    <div class="mt-8 grid grid-cols-2 gap-4 max-w-md mx-auto">
                                        <div class="bg-slate-50 border border-slate-200 p-4 rounded-2xl">
                                            <span class="block text-[11px] uppercase text-slate-400 font-bold">Indice de confiance</span>
                                            <span class="font-black text-slate-900 text-2xl font-outfit tabular-nums">{{ $sample->result->confidence_score }}%</span>
                                        </div>
                                        <div class="bg-slate-50 border border-slate-200 p-4 rounded-2xl">
                                            <span class="block text-[11px] uppercase text-slate-400 font-bold">Qualité biologique</span>
                                            <span class="font-black text-slate-900 text-2xl font-outfit">{{ $sample->result->quality_check === 'Good' ? 'OPTIMALE' : 'FAIBLE' }}</span>
                                        </div>
                                    </div>

                                    @if($sample->result->gel_image_path)
                                        <div class="mt-8 max-w-md mx-auto text-left">
                                            <p class="text-xs font-bold text-slate-500 uppercase mb-2">Gel d'électrophorèse validé</p>
                                            <img src="{{ asset('storage/' . $sample->result->gel_image_path) }}" alt="Gel PCR" class="w-full rounded-2xl border border-slate-200">
                                        </div>
                                    @endif

                                    @if($sample->result->comment)
                                        <div class="mt-8 text-left bg-slate-50 p-6 rounded-2xl border border-slate-200">
                                            <div class="text-[11px] font-bold uppercase text-slate-400 mb-1">Note du biologiste</div>
                                            <p class="text-slate-700 text-sm leading-relaxed">{{ $sample->result->comment }}</p>
                                        </div>
                                    @endif

                                    <div class="mt-8 flex flex-wrap gap-3 justify-center">
                                        <a href="{{ route('client.sample.download', $sample->id) }}"
                                           class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-slate-900 text-white font-bold text-xs uppercase tracking-wider px-7 py-4 rounded-xl shadow-lg transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            Télécharger le PDF
                                        </a>
                                        <a href="{{ route('client.sample.pdf', $sample->id) }}" target="_blank"
                                           class="inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider px-7 py-4 rounded-xl shadow-lg transition">
                                            Aperçu &amp; Imprimer
                                        </a>
                                    </div>
                                </div>
                            @else
                                <div class="py-14 text-center">
                                    <h4 class="text-xl font-black font-outfit text-slate-900">Analyse terminée — Validation administrative en attente</h4>
                                    <p class="mt-2 text-sm text-slate-500 max-w-md mx-auto">
                                        Le biologiste a terminé l'analyse. L'accès au certificat sera débloqué dès validation par l'administrateur.
                                    </p>
                                </div>
                            @endif
                        @else
                            <div class="py-14 text-center">
                                <div class="w-16 h-16 mx-auto mb-4 border-4 border-indigo-500 border-t-transparent rounded-full animate-spin"></div>
                                <h4 class="text-xl font-black font-outfit text-slate-900">Analyse en cours</h4>
                                <p class="mt-2 text-sm text-slate-500 max-w-md mx-auto">
                                    Votre échantillon est au statut « {{ $statusLabel }} ». Vous recevrez les résultats ici dès validation.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Logistics & Verification Column -->
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white shadow-sm rounded-3xl p-7 border border-slate-200/80 text-center">
                        <h3 class="font-black text-slate-900 font-outfit text-xl mb-1">QR <span class="text-indigo-600">BioTag</span></h3>
                        <p class="text-xs text-slate-500 mb-6">Collez cette étiquette sur votre sachet de prélèvement</p>

                        <style>
                            @media print {
                                body * { visibility: hidden; }
                                #qr-print-section, #qr-print-section * { visibility: visible; }
                                #qr-print-section { position: fixed; left: 50%; top: 15%; transform: translateX(-50%); text-align: center; }
                            }
                        </style>

                        <div id="qr-print-section" class="p-6 inline-block mb-6 rounded-2xl bg-slate-50 border-2 border-dashed border-slate-200">
                            <p class="hidden print:block font-bold text-center text-lg mb-3">GenDer Lab — #{{ $sample->id }} ({{ $speciesName }})</p>
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ urlencode($verifyUrl) }}" alt="QR Code de vérification" class="mx-auto block rounded-xl" />
                            <div class="mt-4 bg-white py-2 px-3 rounded-xl text-xs font-mono font-bold text-indigo-700 border border-slate-200">{{ $sample->qr_code }}</div>
                        </div>

                        <div class="space-y-2.5 print:hidden">
                            <a href="{{ route('client.sample.qr', $sample->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs uppercase tracking-wider py-3.5 rounded-xl transition shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Télécharger le Code QR
                            </a>
                            <button type="button" onclick="window.print()" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs uppercase tracking-wider py-3.5 rounded-xl transition cursor-pointer">
                                Imprimer le Tag QR
                            </button>
                            <button type="button" @click="copyText(@js($sample->qr_code), 'qr')"
                                    class="w-full bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs py-3 rounded-xl transition cursor-pointer">
                                <span x-text="copiedQr ? 'Code QR copié !' : 'Copier l\'ID QR'"></span>
                            </button>
                        </div>
                    </div>

                    <!-- Real Public Verification & Share Card -->
                    <div class="bg-slate-900 rounded-3xl p-7 text-white border border-white/10 shadow-xl space-y-4">
                        <h4 class="font-outfit font-bold text-lg">Vérification publique</h4>
                        <p class="text-xs text-slate-400 leading-relaxed">
                            Partagez ce lien avec un acheteur ou vétérinaire pour prouver l'authenticité de l'analyse en ligne.
                        </p>
                        <a href="{{ $verifyUrl }}" target="_blank"
                           class="block w-full text-center bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider py-3 rounded-xl transition">
                            Ouvrir la page de vérification
                        </a>
                        <button type="button" @click="copyText(@js($verifyUrl), 'url')"
                                class="w-full bg-white/10 hover:bg-white/15 text-white font-bold text-xs py-3 rounded-xl border border-white/10 transition cursor-pointer">
                            <span x-text="copiedUrl ? 'Lien copié !' : 'Copier le lien de partage'"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

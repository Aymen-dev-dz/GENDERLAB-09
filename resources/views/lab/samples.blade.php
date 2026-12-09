<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    {{ __('Laboratoire : File d\'Analyses') }}
                </h2>
                <p class="text-slate-300 text-sm mt-1">Réception, suivi PCR et validation des résultats biologiques.</p>
            </div>
            <a href="{{ route('lab.scan') }}" class="inline-flex items-center gap-2 bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-xl shadow-lg transition self-start">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                Scanner un QR BioTag
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen" x-data="{ search: '' }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-6 py-4 rounded-2xl shadow-sm flex items-center gap-3">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <!-- BioStats Dashboard (static Tailwind classes for JIT safety) -->
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 tabular-nums">
                @php
                    $statCards = [
                        ['label' => 'Total', 'val' => $stats['total'], 'box' => 'bg-slate-100 text-slate-700', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 002 2h2a2 2 0 002-2'],
                        ['label' => 'En attente', 'val' => $stats['pending'], 'box' => 'bg-slate-100 text-slate-600', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                        ['label' => 'Réceptionnés', 'val' => $stats['received'], 'box' => 'bg-blue-50 text-blue-600', 'icon' => 'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4'],
                        ['label' => 'En cours PCR', 'val' => $stats['processing'], 'box' => 'bg-amber-50 text-amber-600', 'icon' => 'M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z'],
                        ['label' => 'Certifiés', 'val' => $stats['completed'], 'box' => 'bg-emerald-50 text-emerald-600', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                @endphp
                @foreach($statCards as $s)
                    <div class="bg-white p-4 rounded-2xl shadow-sm border border-slate-200/80 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 truncate">{{ $s['label'] }}</div>
                            <div class="text-3xl font-black text-slate-900 font-outfit mt-1">{{ $s['val'] }}</div>
                        </div>
                        <div class="{{ $s['box'] }} p-2.5 rounded-xl shrink-0">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $s['icon'] }}"/></svg>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Filter Tabs + Live Search -->
            <div class="flex flex-col lg:flex-row justify-between items-stretch lg:items-center gap-4">
                <div class="bg-white p-1.5 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap gap-1">
                    @foreach([
                        '' => 'Tous (' . $stats['total'] . ')',
                        'Pending' => 'En attente (' . $stats['pending'] . ')',
                        'Received' => 'Reçus (' . $stats['received'] . ')',
                        'Processing' => 'En PCR (' . $stats['processing'] . ')',
                        'Completed' => 'Certifiés (' . $stats['completed'] . ')',
                    ] as $key => $val)
                        <a href="{{ route('lab.samples', $key ? ['status' => $key] : []) }}"
                           class="px-4 py-2 rounded-xl text-xs font-bold transition {{ (request('status') == $key || (!request('status') && !$key)) ? 'bg-slate-900 text-white shadow' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                            {{ $val }}
                        </a>
                    @endforeach
                </div>

                <div class="relative w-full lg:w-80">
                    <label for="labSearch" class="sr-only">Rechercher par Bio-ID, QR, espèce ou client</label>
                    <svg class="h-4 w-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    <input type="search" id="labSearch" x-model="search" placeholder="ID, QR, espèce, éleveur..."
                           class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                </div>
            </div>

            <!-- Queue Table -->
            <div class="bg-white overflow-hidden shadow-sm rounded-3xl border border-slate-200/80">
                @if(isset($samples) && $samples->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100">
                                    <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Bio-ID / QR</th>
                                    <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Espèce &amp; Amorce</th>
                                    <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Éleveur &amp; Support</th>
                                    <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-4 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Verdict</th>
                                    <th class="px-6 py-4 text-right text-[11px] font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach($samples as $sample)
                                    @php
                                        $speciesName = $sample->custom_species_name ?: ($sample->species->name ?? 'Espèce');
                                        $sampleTypeLabel = match($sample->sample_type) {
                                            'feather' => 'Plume',
                                            'blood' => 'Sang',
                                            'eggshell' => 'Coquille',
                                            default => ucfirst($sample->sample_type),
                                        };
                                        $analysisLabel = match($sample->analysis_type ?? 'sexage') {
                                            'pathogens' => 'Pathogènes',
                                            'parentage' => 'Parenté',
                                            default => 'Sexage ADN',
                                        };
                                        [$statusClass, $statusLabel] = match($sample->status) {
                                            'Received' => ['bg-blue-50 text-blue-700 border-blue-200', 'Reçu'],
                                            'Processing' => ['bg-amber-50 text-amber-700 border-amber-200', 'En PCR'],
                                            'Completed' => ['bg-emerald-50 text-emerald-700 border-emerald-200', 'Certifié'],
                                            default => ['bg-slate-100 text-slate-700 border-slate-200', 'En attente'],
                                        };
                                        $searchHaystack = strtolower('#' . $sample->id . ' ' . $sample->qr_code . ' ' . $speciesName . ' ' . ($sample->user->name ?? '') . ' ' . ($sample->notes ?? ''));
                                    @endphp
                                    <tr x-show="!search.trim() || @js($searchHaystack).includes(search.trim().toLowerCase())"
                                        class="hover:bg-slate-50/70 transition">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-xs font-mono font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg inline-block border border-indigo-100">
                                                #{{ $sample->id }} · {{ substr($sample->qr_code, 0, 8) }}
                                            </div>
                                            <div class="text-[11px] text-slate-400 mt-1 tabular-nums">{{ $sample->created_at->format('d/m/Y H:i') }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-bold text-slate-900 font-outfit">{{ $speciesName }}</div>
                                            <div class="text-xs text-slate-500 mt-0.5 font-mono">{{ $sample->species->primer_set ?? 'CHD1-STD' }} · <span class="font-sans">{{ $analysisLabel }}</span></div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-semibold text-slate-800">{{ $sample->user->name ?? 'Client' }}</div>
                                            <div class="text-xs text-slate-500 mt-0.5">{{ $sampleTypeLabel }} ×{{ $sample->quantity }} · {{ ($sample->delivery_method ?? 'courier') === 'dropoff' ? 'Dépôt labo' : 'Postal' }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs font-bold rounded-lg border {{ $statusClass }}">
                                                {{ $statusLabel }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-xs font-bold">
                                            @if($sample->result)
                                                @if($sample->result->sex_result === 'Male')
                                                    <span class="text-indigo-600">♂ Mâle ({{ $sample->result->confidence_score }}%)</span>
                                                @elseif($sample->result->sex_result === 'Female')
                                                    <span class="text-pink-600">♀ Femelle ({{ $sample->result->confidence_score }}%)</span>
                                                @else
                                                    <span class="text-slate-600">Non concluant</span>
                                                @endif
                                            @else
                                                <span class="text-slate-300">—</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right">
                                            <div class="inline-flex items-center gap-2">
                                                @if($sample->status === 'Pending')
                                                    <form action="{{ route('lab.sample.status', $sample->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Received">
                                                        <button type="submit" class="px-3 py-2 rounded-xl text-xs font-bold bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 transition cursor-pointer">
                                                            Réceptionner
                                                        </button>
                                                    </form>
                                                @elseif($sample->status === 'Received')
                                                    <form action="{{ route('lab.sample.status', $sample->id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="status" value="Processing">
                                                        <button type="submit" class="px-3 py-2 rounded-xl text-xs font-bold bg-amber-50 hover:bg-amber-500 text-amber-800 hover:text-slate-950 border border-amber-200 transition cursor-pointer">
                                                            Lancer PCR
                                                        </button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('lab.sample.show', $sample->id) }}"
                                                   class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-indigo-600 text-white text-xs font-bold py-2 px-4 rounded-xl transition">
                                                    Analyser
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-16 text-center">
                        <h4 class="text-xl font-black text-slate-900 font-outfit">Aucun échantillon</h4>
                        <p class="text-slate-500 text-sm mt-2">Aucun prélèvement ne correspond à ce filtre pour le moment.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>

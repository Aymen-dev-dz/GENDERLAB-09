<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-3xl text-white leading-tight">
                    {{ __('Administration GenDer Lab') }}
                </h2>
                <p class="text-slate-300 text-sm mt-1">Pilotage financier réel, gestion des rôles, contrôle des accès et catalogue d'espèces.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3 self-start">
                <a href="{{ route('admin.export') }}"
                   class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white border border-white/15 font-bold text-xs uppercase tracking-wider px-4 py-3 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Exporter CSV
                </a>
                <a href="{{ route('lab.samples') }}"
                   class="inline-flex items-center gap-2 bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider px-5 py-3 rounded-xl shadow-lg transition">
                    Accéder au Laboratoire
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen" x-data="{ sampleQuery: '', statusFilter: '', showNewUser: false }">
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

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-900 px-6 py-4 rounded-2xl shadow-sm text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Real Strategic KPIs (4 columns on md+, static Tailwind classes for JIT safety) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 tabular-nums">
                <!-- Real Paid Revenue -->
                <div class="bg-slate-900 rounded-3xl p-5 text-white shadow-xl border border-slate-800 flex flex-col justify-between">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Recettes encaissées</span>
                        <span class="text-[11px] font-extrabold px-2.5 py-0.5 rounded-full {{ $stats['growth'] >= 0 ? 'bg-emerald-500/15 text-emerald-300 border border-emerald-500/30' : 'bg-rose-500/15 text-rose-300 border border-rose-500/30' }}">
                            {{ $stats['growth'] >= 0 ? '+' : '' }}{{ $stats['growth'] }}% (30j)
                        </span>
                    </div>
                    <div>
                        <div class="text-3xl font-black font-outfit text-white">{{ number_format($stats['revenue'], 0, ',', ' ') }} <span class="text-base text-cyan-300">DA</span></div>
                        <div class="text-xs text-slate-400 mt-1">À encaisser : <strong class="text-amber-300">{{ number_format($stats['revenue_pending'], 0, ',', ' ') }} DA</strong></div>
                    </div>
                </div>

                @php
                    $kpis = [
                        ['label' => 'Utilisateurs', 'val' => $stats['users'], 'sub' => 'Comptes enregistrés', 'box' => 'bg-blue-50 text-blue-600', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z'],
                        ['label' => 'Analyses ADN', 'val' => $stats['samples'], 'sub' => $stats['last30'] . ' sur les 30 derniers j.', 'box' => 'bg-indigo-50 text-indigo-600', 'icon' => 'M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10'],
                        ['label' => 'Espèces indexées', 'val' => $stats['species'], 'sub' => 'Catalogue moléculaire', 'box' => 'bg-emerald-50 text-emerald-600', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
                    ];
                @endphp
                @foreach($kpis as $kpi)
                    <div class="bg-white rounded-3xl p-5 border border-slate-200/80 shadow-sm flex flex-col justify-between">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 truncate">{{ $kpi['label'] }}</span>
                            <div class="{{ $kpi['box'] }} p-2.5 rounded-xl shrink-0">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $kpi['icon'] }}"/></svg>
                            </div>
                        </div>
                        <div>
                            <div class="text-3xl font-black font-outfit text-slate-900">{{ $kpi['val'] }}</div>
                            <div class="text-xs text-slate-500 mt-1">{{ $kpi['sub'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Interactive Distribution Matrix -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 tabular-nums">
                @foreach([
                    ['key' => 'Pending', 'label' => 'En attente', 'count' => $status_dist['pending'], 'dot' => 'bg-slate-400'],
                    ['key' => 'Received', 'label' => 'Réceptionnés', 'count' => $status_dist['received'], 'dot' => 'bg-blue-500'],
                    ['key' => 'Processing', 'label' => 'En PCR', 'count' => $status_dist['processing'], 'dot' => 'bg-amber-500'],
                    ['key' => 'Completed', 'label' => 'Certifiés', 'count' => $status_dist['completed'], 'dot' => 'bg-emerald-500'],
                ] as $st)
                    <button type="button"
                            @click="statusFilter = (statusFilter === '{{ $st['key'] }}' ? '' : '{{ $st['key'] }}')"
                            :class="statusFilter === '{{ $st['key'] }}' ? 'ring-2 ring-indigo-600 border-indigo-300 bg-indigo-50/40' : 'border-slate-200/80 bg-white'"
                            class="rounded-2xl border p-4 text-left shadow-sm hover:shadow transition cursor-pointer">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $st['label'] }}</span>
                            <span class="w-2 h-2 rounded-full {{ $st['dot'] }}"></span>
                        </div>
                        <div class="text-2xl font-black font-outfit text-slate-900 mt-1">{{ $st['count'] }}</div>
                    </button>
                @endforeach
            </div>

            <!-- Samples, Payments & Client Access Management -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="p-6 sm:p-8 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h3 class="font-outfit font-black text-xl text-slate-900">Échantillons, Paiements &amp; Accès Certificats</h3>
                        <p class="text-xs text-slate-500 mt-1">Contrôle réel des encaissements (DA), déblocage des rapports clients, vérification QR et suppression.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <label for="adminSampleSearch" class="sr-only">Rechercher un dossier</label>
                        <input id="adminSampleSearch" type="search" x-model="sampleQuery" placeholder="Rechercher #ID, client, espèce, QR..."
                               class="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2 text-xs text-slate-900 w-64 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                        <button x-show="statusFilter || sampleQuery" x-cloak type="button" @click="statusFilter = ''; sampleQuery = ''"
                                class="text-xs font-bold text-indigo-600 hover:underline cursor-pointer">
                            Réinitialiser
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="bg-slate-50 border-b border-slate-100">
                            <tr>
                                <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Échantillon</th>
                                <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Client &amp; Espèce</th>
                                <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Statut &amp; Verdict</th>
                                <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Paiement</th>
                                <th class="px-6 py-3.5 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">Accès Client</th>
                                <th class="px-6 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider text-slate-500">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($samples as $s)
                                @php
                                    $spName = $s->custom_species_name ?: ($s->species->name ?? 'Espèce');
                                    $price = (int) ($s->estimated_price ?: 1500);
                                    $stClass = match($s->status) {
                                        'Received' => 'bg-blue-50 text-blue-700 border-blue-200',
                                        'Processing' => 'bg-amber-50 text-amber-800 border-amber-200',
                                        'Completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                    $verdictBadge = match(optional($s->result)->sex_result) {
                                        'Male' => ['bg-indigo-50 text-indigo-700 border-indigo-200', '♂ ZZ'],
                                        'Female' => ['bg-pink-50 text-pink-700 border-pink-200', '♀ ZW'],
                                        'Inconclusive' => ['bg-amber-50 text-amber-800 border-amber-200', '? Reprise'],
                                        default => null,
                                    };
                                    $searchBlob = mb_strtolower("#{$s->id} {$s->id} {$s->qr_code} {$spName} {$s->user->name} {$s->user->email} {$s->notes}", 'UTF-8');
                                @endphp
                                <tr data-status="{{ $s->status }}"
                                    data-search="{{ $searchBlob }}"
                                    x-show="(statusFilter === '' || statusFilter === $el.dataset.status) && (sampleQuery.trim() === '' || $el.dataset.search.includes(sampleQuery.toLowerCase().trim()))"
                                    class="hover:bg-slate-50/70 transition">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('lab.sample.show', $s->id) }}" class="font-mono font-bold text-sm text-indigo-600 hover:underline">#{{ $s->id }}</a>
                                            <a href="{{ route('verify.qr', $s->qr_code) }}" target="_blank" class="text-[11px] font-semibold text-cyan-700 bg-cyan-50 border border-cyan-200 px-2 py-0.5 rounded-md hover:bg-cyan-100">
                                                Voir QR
                                            </a>
                                        </div>
                                        <div class="text-[11px] font-mono text-slate-400 mt-0.5">{{ substr($s->qr_code, 0, 8) }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="text-sm font-bold text-slate-900">{{ $s->user->name }}</div>
                                        <div class="text-xs italic text-slate-500">{{ $spName }}</div>
                                        <div class="text-[11px] font-semibold text-indigo-700 mt-0.5">{{ \App\Models\Sample::formatAnalysisTypes($s->analysis_type, true) }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-1.5">
                                            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $stClass }}">
                                                {{ $s->status }}
                                            </span>
                                            @if($verdictBadge)
                                                <span class="px-2 py-1 rounded-full text-[11px] font-bold border {{ $verdictBadge[0] }}">
                                                    {{ $verdictBadge[1] }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap tabular-nums">
                                        <form action="{{ route('admin.sample.payment', $s->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold border transition cursor-pointer {{ $s->is_paid ? 'bg-emerald-50 text-emerald-800 border-emerald-200 hover:bg-emerald-100' : 'bg-amber-50 text-amber-800 border-amber-200 hover:bg-amber-100' }}">
                                                {{ $s->is_paid ? 'Payé' : 'À payer' }} · {{ number_format($price, 0, ',', ' ') }} DA
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border {{ $s->client_access_granted ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                            {{ $s->client_access_granted ? 'Activé' : 'Bloqué' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="inline-flex items-center gap-2">
                                            <form action="{{ route('admin.sample.access', $s->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-bold text-white transition cursor-pointer {{ $s->client_access_granted ? 'bg-slate-800 hover:bg-slate-700' : 'bg-emerald-600 hover:bg-emerald-500' }}">
                                                    {{ $s->client_access_granted ? 'Révoquer' : 'Autoriser' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.sample.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cet échantillon ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-3 py-1.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-500 transition cursor-pointer">
                                                    Supprimer
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">Aucun échantillon enregistré.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Users & Roles + Species Catalog Management -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">

                <!-- Real User Role & Account Manager -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
                        <div>
                            <h3 class="font-outfit font-black text-xl text-slate-900">Utilisateurs &amp; Rôles</h3>
                            <p class="text-xs text-slate-500 mt-1">Créez un compte biologiste/éleveur ou modifiez les permissions.</p>
                        </div>
                        <button type="button" @click="showNewUser = !showNewUser"
                                class="px-3.5 py-2 rounded-xl bg-indigo-600 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer shrink-0">
                            <span x-text="showNewUser ? 'Fermer' : '+ Nouveau compte'"></span>
                        </button>
                    </div>

                    <form x-show="showNewUser" x-cloak action="{{ route('admin.user.store') }}" method="POST"
                          class="p-6 bg-slate-50/80 border-b border-slate-100 space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="new_user_name" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Nom complet *</label>
                                <input id="new_user_name" type="text" name="name" required placeholder="Dr. Karim..." class="w-full rounded-xl border-slate-200 text-xs py-2.5">
                            </div>
                            <div>
                                <label for="new_user_email" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Email *</label>
                                <input id="new_user_email" type="email" name="email" required placeholder="nom@domaine.dz" class="w-full rounded-xl border-slate-200 text-xs py-2.5">
                            </div>
                            <div>
                                <label for="new_user_role" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Rôle *</label>
                                <select id="new_user_role" name="role" class="w-full rounded-xl border-slate-200 text-xs py-2.5 font-bold">
                                    <option value="client">Client / Éleveur</option>
                                    <option value="biologist">Biologiste</option>
                                    <option value="admin">Administrateur</option>
                                </select>
                            </div>
                            <div>
                                <label for="new_user_password" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Mot de passe *</label>
                                <input id="new_user_password" type="password" name="password" required minlength="6" placeholder="Min. 6 caractères" class="w-full rounded-xl border-slate-200 text-xs py-2.5">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-xs font-bold transition cursor-pointer">
                                Créer l'utilisateur
                            </button>
                        </div>
                    </form>

                    <div class="divide-y divide-slate-100">
                        @foreach($users as $u)
                            @php
                                $roleBadge = match($u->role) {
                                    'admin' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                    'biologist' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    default => 'bg-slate-100 text-slate-700 border-slate-200',
                                };
                            @endphp
                            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-sm text-slate-900 truncate">{{ $u->name }}</span>
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase border {{ $roleBadge }}">{{ $u->role }}</span>
                                    </div>
                                    <div class="text-xs text-slate-500 truncate">{{ $u->email }} · {{ $u->samples_count }} analyse(s)</div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <form action="{{ route('admin.user.role', $u->id) }}" method="POST" class="flex items-center gap-2">
                                        @csrf
                                        <label for="role_user_{{ $u->id }}" class="sr-only">Rôle de {{ $u->name }}</label>
                                        <select id="role_user_{{ $u->id }}" name="role" class="bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold py-2 px-3 text-slate-800">
                                            <option value="client" @selected($u->role === 'client')>Client</option>
                                            <option value="biologist" @selected($u->role === 'biologist')>Biologiste</option>
                                            <option value="admin" @selected($u->role === 'admin')>Admin</option>
                                        </select>
                                        <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-indigo-600 text-white text-xs font-bold transition cursor-pointer">
                                            Appliquer
                                        </button>
                                    </form>
                                    @if($u->id !== Auth::id() && $u->samples_count === 0)
                                        <form action="{{ route('admin.user.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Supprimer ce compte ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-bold border border-rose-200 transition cursor-pointer">
                                                Retirer
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Real Species & PCR Primer Catalog -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-100">
                        <h3 class="font-outfit font-black text-xl text-slate-900">Catalogue Espèces &amp; Amorces PCR</h3>
                        <p class="text-xs text-slate-500 mt-1">Les espèces ajoutées ici apparaissent immédiatement dans le formulaire client.</p>
                    </div>

                    <form action="{{ route('admin.species.store') }}" method="POST" class="p-6 bg-slate-50/70 border-b border-slate-100 space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label for="sp_name" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Nom scientifique *</label>
                                <input id="sp_name" type="text" name="name" required placeholder="Ex: Ara chloropterus" class="w-full rounded-xl border-slate-200 text-xs py-2.5">
                            </div>
                            <div>
                                <label for="sp_family" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Famille *</label>
                                <input id="sp_family" type="text" name="family" required placeholder="Ex: Psittacidae" class="w-full rounded-xl border-slate-200 text-xs py-2.5">
                            </div>
                            <div>
                                <label for="sp_primer" class="block text-[11px] font-bold uppercase text-slate-500 mb-1">Jeu d'amorces *</label>
                                <input id="sp_primer" type="text" name="primer_set" required placeholder="Ex: P2/P8" class="w-full rounded-xl border-slate-200 text-xs py-2.5">
                            </div>
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input type="text" name="description" placeholder="Note biologique optionnelle..." class="flex-1 rounded-xl border-slate-200 text-xs py-2.5">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-slate-900 text-white text-xs font-bold transition cursor-pointer shrink-0">
                                + Ajouter l'espèce
                            </button>
                        </div>
                    </form>

                    <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
                        @foreach($speciesList as $sp)
                            <div class="p-4 px-6 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                                <div class="min-w-0">
                                    <div class="font-bold text-sm italic text-slate-900 truncate">{{ $sp->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $sp->family }} · Amorce : <span class="font-mono text-indigo-600">{{ $sp->primer_set ?: 'CHD1' }}</span> · {{ $sp->samples_count }} dossier(s)</div>
                                </div>
                                @if($sp->samples_count === 0)
                                    <form action="{{ route('admin.species.destroy', $sp->id) }}" method="POST" onsubmit="return confirm('Supprimer cette espèce du catalogue ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-600 text-rose-700 hover:text-white text-xs font-bold border border-rose-200 transition cursor-pointer">
                                            Retirer
                                        </button>
                                    </form>
                                @else
                                    <span class="text-[11px] font-semibold text-slate-400">Utilisée</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

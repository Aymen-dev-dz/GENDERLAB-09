<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-outfit font-black text-2xl sm:text-3xl text-white leading-tight">
                    Guide du Prélèvement &amp; Assistance
                </h2>
                <p class="text-slate-300 text-sm mt-1">
                    Protocoles illustrés, tutoriel vidéo et assistant biologiste en direct.
                </p>
            </div>
            <div class="flex items-center gap-3 self-start sm:self-auto">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white bg-white/10 hover:bg-white/15 px-4 py-2.5 rounded-xl border border-white/10 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Tableau de bord
                </a>
                <a href="{{ route('client.submit') }}"
                   class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-[#030914] bg-gradient-to-r from-cyan-400 to-emerald-400 hover:from-cyan-300 hover:to-emerald-300 px-4 py-2.5 rounded-xl shadow-md transition">
                    Nouvelle analyse
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </x-slot>

    @php
        $tutorialVideoPath = null;
        foreach (['videos/tuto-prelevement.mp4', 'videos/tuto-prelevement.webm', 'videos/tuto-prelevement.mov'] as $candidate) {
            if (file_exists(public_path($candidate))) {
                $tutorialVideoPath = asset($candidate);
                break;
            }
        }
    @endphp

    <div class="-my-12 py-12 bg-gradient-to-b from-[#061830] via-[#0A2547] to-[#061830] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Main Content Left (8 cols) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Intro Card -->
                <div class="bg-slate-900/75 rounded-3xl p-6 sm:p-8 border border-cyan-500/20 shadow-2xl backdrop-blur-xl">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        <div class="max-w-xl">
                            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/15 border border-emerald-400/30 text-emerald-300 text-[11px] font-bold uppercase tracking-wider mb-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Protocole Certifié Algérie
                            </span>
                            <h3 class="text-2xl sm:text-3xl font-black font-outfit text-white tracking-tight leading-tight mb-2.5">
                                Préparez et envoyez vos échantillons en toute sécurité
                            </h3>
                            <p class="text-slate-300 text-sm leading-relaxed">
                                Suivez nos bonnes pratiques pour les prélèvements (Plume, Sang ou Coquille) et recevez vos résultats certifiés sous <strong class="text-white">24h à 72h</strong> avec une précision de <strong class="text-emerald-300">99,9 %</strong>.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-slate-700/70 bg-slate-800/60 p-4 w-full md:w-60 shrink-0">
                            <p class="text-[11px] uppercase tracking-wider text-cyan-300 font-extrabold mb-3">Parcours rapide</p>
                            <ul class="space-y-2.5">
                                @foreach(['1. Choix du support', '2. Prélèvement propre', '3. Sachet & QR BioTag', '4. Envoi / Dépôt labo'] as $step)
                                    <li class="flex items-center gap-2.5 text-slate-200 text-xs font-semibold">
                                        <span class="w-5 h-5 rounded-md bg-emerald-500/20 border border-emerald-400/30 text-emerald-300 flex items-center justify-center shrink-0">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                        </span>
                                        {{ $step }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Dedicated Video Tutorial Section -->
                <div class="bg-gradient-to-br from-slate-900 to-indigo-950 rounded-3xl p-6 sm:p-8 text-white border border-indigo-500/25 shadow-xl">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-5">
                        <div>
                            <div class="inline-flex items-center gap-2 text-cyan-300 text-[11px] font-bold uppercase tracking-widest mb-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                Tutoriel Vidéo
                            </div>
                            <h3 class="text-xl sm:text-2xl font-black font-outfit text-white tracking-tight">
                                Démonstration pas à pas du prélèvement
                            </h3>
                        </div>
                        @if($tutorialVideoPath)
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-emerald-500/20 border border-emerald-400/35 text-emerald-300 text-xs font-bold w-fit">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                Vidéo disponible
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-amber-500/20 border border-amber-400/35 text-amber-300 text-xs font-bold w-fit">
                                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                Emplacement prêt • Vidéo à venir
                            </span>
                        @endif
                    </div>

                    <!-- 16:9 Video Frame -->
                    <div class="relative aspect-video w-full rounded-2xl overflow-hidden border border-white/15 bg-slate-950 shadow-inner">
                        @if($tutorialVideoPath)
                            <video controls playsinline preload="metadata"
                                   class="w-full h-full object-contain bg-black">
                                <source src="{{ $tutorialVideoPath }}" type="video/mp4">
                                Votre navigateur ne supporte pas la lecture vidéo.
                            </video>
                        @else
                            <img src="{{ asset('images/how_it_works.png') }}"
                                 alt="Aperçu tutoriel prélèvement GenDer Lab"
                                 class="absolute inset-0 w-full h-full object-cover opacity-30">
                            <div class="absolute inset-0 bg-gradient-to-br from-slate-950/85 via-slate-900/80 to-indigo-950/85 flex flex-col items-center justify-center p-6 text-center">
                                <div class="w-16 h-16 rounded-full bg-cyan-400/20 border border-cyan-400/45 flex items-center justify-center mb-4 shadow-[0_0_28px_rgba(34,211,238,0.25)]">
                                    <svg class="w-7 h-7 text-cyan-300 ml-1" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </div>
                                <p class="font-outfit font-bold text-white text-base sm:text-lg mb-1">
                                    Espace réservé au tutoriel vidéo GenDer Lab
                                </p>
                                <p class="text-xs sm:text-sm text-slate-300 max-w-md leading-relaxed">
                                    La vidéo explicative (geste de prélèvement des plumes, mise en sachet et collage du QR BioTag) s'affichera ici automatiquement.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Interactive Protocol by Support + Packaging Card -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" x-data="{ activeGuide: 'feather' }">

                    <!-- Protocol Tabs -->
                    <div class="bg-slate-900/75 rounded-3xl p-6 border border-cyan-500/20 shadow-2xl backdrop-blur-xl">
                        <h3 class="text-lg font-black font-outfit text-white mb-4">Protocole par support</h3>

                        <div class="grid grid-cols-3 gap-1.5 p-1 rounded-xl bg-slate-800/80 border border-slate-700/70 mb-5">
                            <button type="button" @click="activeGuide = 'feather'"
                                    :class="activeGuide === 'feather' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/40 shadow-sm' : 'text-slate-400 border border-transparent hover:text-white'"
                                    class="py-2 px-3 rounded-lg text-xs font-bold transition">
                                Plume
                            </button>
                            <button type="button" @click="activeGuide = 'blood'"
                                    :class="activeGuide === 'blood' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/40 shadow-sm' : 'text-slate-400 border border-transparent hover:text-white'"
                                    class="py-2 px-3 rounded-lg text-xs font-bold transition">
                                Sang
                            </button>
                            <button type="button" @click="activeGuide = 'eggshell'"
                                    :class="activeGuide === 'eggshell' ? 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/40 shadow-sm' : 'text-slate-400 border border-transparent hover:text-white'"
                                    class="py-2 px-3 rounded-lg text-xs font-bold transition">
                                Coquille
                            </button>
                        </div>

                        <!-- Feather -->
                        <div x-show="activeGuide === 'feather'" class="space-y-3.5">
                            <div class="p-3.5 rounded-2xl bg-emerald-500/10 border border-emerald-400/25">
                                <p class="text-[11px] font-extrabold text-emerald-300 uppercase tracking-wider mb-1">Recommandé • Non invasif</p>
                                <p class="text-xs text-slate-200 leading-relaxed">
                                    Prélevez <strong>3 à 4 plumes pectorales ou ventrales</strong> arrachées délicatement avec leur bulbe (calamus) intact.
                                </p>
                            </div>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Ne coupez jamais la plume aux ciseaux (le bulbe contient l'ADN).</li>
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Ne touchez pas la base avec les doigts ; utilisez une pince propre.</li>
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Glissez directement dans un sachet zip individuel étiqueté.</li>
                            </ul>
                        </div>

                        <!-- Blood -->
                        <div x-show="activeGuide === 'blood'" x-cloak class="space-y-3.5">
                            <div class="p-3.5 rounded-2xl bg-cyan-500/10 border border-cyan-400/25">
                                <p class="text-[11px] font-extrabold text-cyan-300 uppercase tracking-wider mb-1">Carte FTA / Buvard</p>
                                <p class="text-xs text-slate-200 leading-relaxed">
                                    Déposez <strong>1 à 2 gouttes de sang</strong> sur papier buvard stérile ou carte FTA dédiée.
                                </p>
                            </div>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Laissez sécher 10 minutes à l'air libre, à l'abri de la poussière.</li>
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Ne fermez jamais le sachet tant que le buvard est humide.</li>
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Isolez chaque oiseau dans un sachet séparé avec son QR BioTag.</li>
                            </ul>
                        </div>

                        <!-- Eggshell -->
                        <div x-show="activeGuide === 'eggshell'" x-cloak class="space-y-3.5">
                            <div class="p-3.5 rounded-2xl bg-indigo-500/15 border border-indigo-400/30">
                                <p class="text-[11px] font-extrabold text-indigo-300 uppercase tracking-wider mb-1">Dès l'éclosion</p>
                                <p class="text-xs text-slate-200 leading-relaxed">
                                    Récupérez un fragment de coquille contenant la <strong>membrane interne sèche</strong> juste après la naissance.
                                </p>
                            </div>
                            <ul class="space-y-2 text-xs text-slate-300">
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Vérifiez que la membrane fine blanche reste collée à la coquille.</li>
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Laissez sécher naturellement avant de fermer le tube ou sachet.</li>
                                <li class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400 mt-1.5 shrink-0"></span>Évitez tout mélange entre œufs d'un même nid.</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Protection Image Card -->
                    <div class="relative rounded-3xl overflow-hidden border border-slate-200 shadow-sm min-h-[300px] group">
                        <img src="{{ asset('images/emballage_tracabilite.jpg') }}" alt="Emballage sécurisé et traçabilité QR BioTag" class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent"></div>
                        <div class="absolute inset-0 p-6 flex flex-col justify-end">
                            <span class="inline-flex w-fit px-2.5 py-1 bg-white/15 backdrop-blur-md rounded-lg text-white text-[10px] font-bold uppercase tracking-widest border border-white/20 mb-2.5">
                                Emballage &amp; Traçabilité
                            </span>
                            <h4 class="text-xl font-black font-outfit text-white tracking-tight mb-1.5">Protégez chaque prélèvement</h4>
                            <p class="text-xs text-slate-200 leading-relaxed">
                                Utilisez un sachet zip propre par oiseau, joignez le QR BioTag imprimé et envoyez le tout dans une enveloppe rigide.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Do's & Don'ts -->
                <div class="bg-slate-900/75 rounded-3xl p-6 sm:p-8 border border-cyan-500/20 shadow-2xl backdrop-blur-xl">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                        <h3 class="text-xl font-black font-outfit text-white">Expédition &amp; Réception</h3>
                        <span class="text-xs font-bold text-cyan-300 bg-cyan-500/15 border border-cyan-400/25 px-3 py-1 rounded-full w-fit">Laboratoire Algérie • 24h à 72h</span>
                    </div>
                    <p class="text-slate-300 text-sm leading-relaxed mb-6">
                        Envoyez votre colis via un transporteur ou déposez-le directement au laboratoire. Les analyses (Sexage ADN, Parenté ou Bilan Pathogènes) démarrent dès réception.
                    </p>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div class="rounded-2xl bg-emerald-500/10 p-5 border border-emerald-400/25">
                            <div class="flex items-center gap-2.5 mb-3.5">
                                <span class="w-7 h-7 rounded-full bg-emerald-500/20 text-emerald-300 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                </span>
                                <p class="text-xs font-extrabold text-white uppercase tracking-wider">À faire</p>
                            </div>
                            <ul class="space-y-2">
                                @foreach(['Conserver les prélèvements au sec', 'Un sachet individuel par oiseau', 'Joindre ou coller le QR BioTag lisible'] as $do)
                                    <li class="flex items-start gap-2 text-emerald-200/90 text-xs font-semibold">
                                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-emerald-400 shrink-0"></span>
                                        {{ $do }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="rounded-2xl bg-rose-500/10 p-5 border border-rose-400/25">
                            <div class="flex items-center gap-2.5 mb-3.5">
                                <span class="w-7 h-7 rounded-full bg-rose-500/20 text-rose-300 flex items-center justify-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12"/></svg>
                                </span>
                                <p class="text-xs font-extrabold text-white uppercase tracking-wider">À éviter</p>
                            </div>
                            <ul class="space-y-2">
                                @foreach(['Plumes ramassées au sol ou sans bulbe', 'Sachet humide ou fermé avant séchage', 'Exposition directe à la chaleur / soleil'] as $dont)
                                    <li class="flex items-start gap-2 text-rose-200/90 text-xs font-semibold">
                                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-rose-400 shrink-0"></span>
                                        {{ $dont }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar (4 cols): Assistant Labo & Support Direct -->
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-6" x-data="{
                    draft: '',
                    loading: false,
                    messages: [
                        { id: 1, role: 'assistant', text: 'Bienvenue sur le support GenDer Lab. Posez une question sur une espèce, le prélèvement (Plume, Sang, Coquille), les tarifs ou vos analyses en cours.' }
                    ],
                    async send(preset = null) {
                        const question = (preset !== null ? preset : this.draft).trim();
                        if (!question || this.loading) return;
                        this.messages.push({ id: Date.now(), role: 'user', text: question });
                        if (preset === null) this.draft = '';
                        this.loading = true;
                        try {
                            const res = await fetch('{{ route('client.assistant') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ question })
                            });
                            const data = await res.json();
                            this.messages.push({ id: Date.now() + 1, role: 'assistant', text: data.reply || 'Réponse indisponible.' });
                        } catch (e) {
                            this.messages.push({ id: Date.now() + 1, role: 'assistant', text: 'Erreur réseau lors de la connexion au serveur.' });
                        } finally {
                            this.loading = false;
                            this.$nextTick(() => {
                                this.$refs.messages.scrollTop = this.$refs.messages.scrollHeight;
                            });
                        }
                    }
                }">

                <!-- Assistant Labo Card (Dark Indigo IA Biologiste style) -->
                <div class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 text-white border border-indigo-500/25 shadow-xl flex flex-col h-[520px] relative overflow-hidden">
                    <div class="flex items-center gap-3.5 pb-4 mb-4 border-b border-white/10">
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

                    <!-- Quick chips -->
                    <div class="flex flex-wrap gap-1.5 mb-3">
                        @foreach(['Protocole plume', 'Tarifs', 'Délais', 'Mon statut'] as $chip)
                            <button type="button" @click="send('{{ $chip }}')" :disabled="loading"
                                    class="px-2.5 py-1 rounded-full bg-white/5 hover:bg-cyan-500/20 border border-white/10 hover:border-cyan-400/40 text-[11px] font-semibold text-slate-200 hover:text-cyan-200 transition">
                                {{ $chip }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Messages -->
                    <div x-ref="messages" x-init="$watch('messages', () => { $nextTick(() => { $refs.messages.scrollTop = $refs.messages.scrollHeight; }); })"
                         class="flex-1 overflow-y-auto space-y-3 mb-4 pr-1 custom-scrollbar">
                        <template x-for="message in messages" :key="message.id">
                            <div class="flex w-full" :class="message.role === 'user' ? 'justify-end' : 'justify-start'">
                                <div :class="message.role === 'user'
                                    ? 'bg-gradient-to-br from-cyan-500 to-indigo-600 text-white px-3.5 py-2.5 rounded-2xl rounded-tr-sm text-xs max-w-[85%] shadow-md'
                                    : 'bg-slate-900/80 text-slate-200 border border-slate-700/80 px-3.5 py-2.5 rounded-2xl rounded-tl-sm text-xs max-w-[88%]'"
                                     class="leading-relaxed break-words" x-text="message.text"></div>
                            </div>
                        </template>
                        <div x-show="loading" x-cloak class="flex justify-start">
                            <div class="bg-slate-900/80 text-cyan-300 border border-slate-700/80 px-3.5 py-2 rounded-2xl text-xs animate-pulse">
                                Recherche en cours...
                            </div>
                        </div>
                    </div>

                    <!-- Input -->
                    <div class="mt-auto">
                        <div class="relative flex items-center">
                            <input x-model="draft" @keydown.enter.prevent="send()" type="text"
                                   placeholder="Posez votre question..."
                                   class="w-full bg-slate-900/85 border border-slate-700 rounded-xl py-3 pl-4 pr-12 text-xs text-white focus:outline-none focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 placeholder:text-slate-400">
                            <button @click="send()" type="button" :disabled="loading"
                                    class="absolute right-1.5 w-8 h-8 bg-white hover:bg-cyan-300 rounded-lg flex items-center justify-center text-slate-900 transition">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Support Direct Labo -->
                <div class="bg-slate-900/75 rounded-3xl p-6 border border-cyan-500/20 shadow-2xl backdrop-blur-xl">
                    <h4 class="text-base font-black font-outfit text-white mb-1.5">Support Direct Labo</h4>
                    <p class="text-slate-300 text-xs leading-relaxed mb-4">
                        Un doute avant votre prélèvement ? Notre équipe de biologistes est à votre écoute.
                    </p>

                    <div class="space-y-2.5">
                        <a href="tel:0798918903"
                           class="flex items-center gap-3 bg-slate-800/70 hover:bg-slate-800 p-3 rounded-xl border border-slate-700/80 transition">
                            <span class="w-8 h-8 rounded-lg bg-cyan-500/20 text-cyan-300 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <div>
                                <p class="text-[10px] text-slate-400 uppercase font-bold">Téléphone Labo</p>
                                <p class="text-xs font-bold text-white">0798 91 89 03</p>
                            </div>
                        </a>
                        <a href="mailto:info.genderlab.dz@gmail.com"
                           class="flex items-center gap-3 bg-slate-800/70 hover:bg-slate-800 p-3 rounded-xl border border-slate-700/80 transition">
                            <span class="w-8 h-8 rounded-lg bg-emerald-500/20 text-emerald-300 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <div class="min-w-0">
                                <p class="text-[10px] text-slate-400 uppercase font-bold">E-mail</p>
                                <p class="text-xs font-bold text-white truncate">info.genderlab.dz@gmail.com</p>
                            </div>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
    </div>

    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</x-app-layout>

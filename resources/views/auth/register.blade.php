<x-guest-layout>
    <!-- Mode Switcher Tabs -->
    <div class="grid grid-cols-2 gap-1.5 p-1 rounded-2xl bg-slate-900 border border-white/10 mb-7">
        <a href="{{ route('login') }}"
           class="py-2.5 text-center rounded-xl text-xs font-bold uppercase tracking-wider text-slate-300 hover:text-white transition">
            Connexion
        </a>
        <a href="{{ route('register') }}"
           class="py-2.5 text-center rounded-xl text-xs font-extrabold uppercase tracking-wider bg-cyan-400 text-slate-950 shadow">
            Inscription
        </a>
    </div>

    <div class="mb-6">
        <h1 class="font-outfit font-black text-2xl text-white">Créer un compte éleveur</h1>
        <p class="text-slate-400 text-xs mt-1 leading-relaxed">
            Déposez vos prélèvements, suivez vos PCR et téléchargez vos certificats PDF.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4" x-data="{ showPassword: false }">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Nom complet *</label>
            <input id="name"
                   type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Ex: Mohamed Amine"
                   required autofocus autocomplete="name"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Adresse Email *</label>
            <input id="email"
                   type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="votre@email.com"
                   required autocomplete="username"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <!-- Optional Phone & Breeder ID -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            <div>
                <label for="phone" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Téléphone</label>
                <input id="phone"
                       type="tel"
                       name="phone"
                       value="{{ old('phone') }}"
                       placeholder="0669..."
                       autocomplete="tel"
                       class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
                <x-input-error :messages="$errors->get('phone')" class="mt-1.5 text-rose-300 text-xs" />
            </div>
            <div>
                <label for="breeder_id" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Affixe / ID Éleveur</label>
                <input id="breeder_id"
                       type="text"
                       name="breeder_id"
                       value="{{ old('breeder_id') }}"
                       placeholder="Ex: DZ-ELV-02"
                       class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
                <x-input-error :messages="$errors->get('breeder_id')" class="mt-1.5 text-rose-300 text-xs" />
            </div>
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Mot de passe *</label>
            <div class="relative">
                <input id="password"
                       :type="showPassword ? 'text' : 'password'"
                       name="password"
                       placeholder="Minimum 8 caractères"
                       required autocomplete="new-password"
                       class="block w-full bg-slate-900/90 border border-white/15 rounded-xl pl-4 pr-11 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
                <button type="button" @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe'"
                        class="absolute inset-y-0 right-0 px-3.5 text-slate-400 hover:text-cyan-300 transition cursor-pointer">
                    <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Confirmation *</label>
            <input id="password_confirmation"
                   :type="showPassword ? 'text' : 'password'"
                   name="password_confirmation"
                   placeholder="Répétez le mot de passe"
                   required autocomplete="new-password"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <button type="submit"
                class="w-full mt-2 bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-lg shadow-cyan-500/20 transition cursor-pointer">
            Créer mon compte
        </button>
    </form>
</x-guest-layout>

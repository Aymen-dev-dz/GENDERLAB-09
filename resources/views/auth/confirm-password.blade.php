<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-outfit font-black text-2xl text-white">Confirmation requise</h1>
        <p class="text-slate-400 text-xs mt-1.5 leading-relaxed">
            Veuillez saisir votre mot de passe pour accéder à cette zone sécurisée.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <label for="password" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider transition cursor-pointer">
            Confirmer
        </button>
    </form>
</x-guest-layout>

<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-outfit font-black text-2xl text-white">Mot de passe oublié</h1>
        <p class="text-slate-400 text-xs mt-1.5 leading-relaxed">
            Indiquez votre adresse email pour recevoir un lien de réinitialisation.
        </p>
    </div>

    <x-auth-session-status class="mb-4 text-emerald-300 text-xs font-semibold bg-emerald-500/15 border border-emerald-400/30 rounded-xl px-4 py-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Adresse Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   placeholder="votre@email.com"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <button type="submit"
                class="w-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-lg transition cursor-pointer">
            Envoyer le lien de réinitialisation
        </button>

        <div class="text-center pt-2">
            <a href="{{ route('login') }}" class="text-xs text-cyan-300 hover:underline font-semibold">Retour à la connexion</a>
        </div>
    </form>
</x-guest-layout>

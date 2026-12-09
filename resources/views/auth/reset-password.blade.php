<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-outfit font-black text-2xl text-white">Nouveau mot de passe</h1>
        <p class="text-slate-400 text-xs mt-1">Définissez un nouveau mot de passe sécurisé pour votre compte.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Adresse Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white placeholder:text-slate-500 focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <div>
            <label for="password" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Nouveau mot de passe</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <div>
            <label for="password_confirmation" class="block text-slate-300 text-[11px] font-bold uppercase tracking-wider mb-1.5">Confirmation</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="block w-full bg-slate-900/90 border border-white/15 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20 transition" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5 text-rose-300 text-xs" />
        </div>

        <button type="submit"
                class="w-full bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider py-3.5 rounded-xl shadow-lg transition cursor-pointer">
            Réinitialiser le mot de passe
        </button>
    </form>
</x-guest-layout>

<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-outfit font-black text-2xl text-white">Vérifiez votre email</h1>
        <p class="text-slate-400 text-xs mt-1.5 leading-relaxed">
            Merci pour votre inscription. Cliquez sur le lien reçu par email pour activer votre compte.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 text-xs font-semibold text-emerald-300 bg-emerald-500/15 border border-emerald-400/30 rounded-xl px-4 py-3">
            Un nouveau lien de vérification vient d'être envoyé à votre adresse email.
        </div>
    @endif

    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="px-5 py-3 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider transition cursor-pointer">
                Renvoyer l'email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-xs font-semibold text-slate-300 hover:text-cyan-300 underline cursor-pointer">
                Se déconnecter
            </button>
        </form>
    </div>
</x-guest-layout>

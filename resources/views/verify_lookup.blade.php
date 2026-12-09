<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Vérifier un certificat QR BioTag — GenDer Lab</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css'])
    </head>
    <body class="font-inter antialiased hero-bg min-h-screen flex items-center justify-center p-6">
        <div class="max-w-lg w-full">
            <div class="text-center mb-8">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-xl">
                        <img src="{{ asset('images/logo.png') }}" alt="GenDer Lab" class="w-8 h-8 object-contain">
                    </div>
                    <span class="font-outfit font-black text-2xl text-white tracking-tight">GenDer <span class="text-cyan-300">Lab</span></span>
                </a>
                <h1 class="font-outfit font-black text-2xl sm:text-3xl text-white tracking-tight">Vérification d'Authenticité QR</h1>
                <p class="text-xs font-semibold text-cyan-200/75 uppercase tracking-widest mt-1">Registre Officiel Moléculaire Algérie</p>
            </div>

            <div class="bg-slate-950/85 backdrop-blur-xl border border-white/15 rounded-3xl p-8 shadow-2xl space-y-6">
                @if(!empty($lookupError))
                    <div class="bg-rose-500/15 border border-rose-400/30 text-rose-200 rounded-2xl px-4 py-3 text-xs font-semibold">
                        {{ $lookupError }}
                    </div>
                @endif

                <form action="{{ route('verify.index') }}" method="GET" class="space-y-4">
                    <div>
                        <label for="verify_code_input" class="block text-xs font-bold uppercase tracking-wider text-slate-300 mb-2">
                            Code QR BioTag, référence (#ID) ou URL
                        </label>
                        <input id="verify_code_input" type="text" name="code" value="{{ $queryCode ?? '' }}" required autofocus
                               placeholder="Ex: 805084bf, #3 ou UUID complet..."
                               class="w-full rounded-2xl bg-slate-900 border border-white/15 px-4 py-3.5 text-sm font-mono text-white placeholder:text-slate-500 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 rounded-2xl bg-cyan-400 hover:bg-cyan-300 text-slate-950 font-extrabold text-xs uppercase tracking-wider shadow-lg transition cursor-pointer">
                        Vérifier le certificat
                    </button>
                </form>

                <p class="text-xs text-slate-400 leading-relaxed">
                    Ce registre public permet à tout acheteur, éleveur ou vétérinaire de contrôler l'authenticité d'un certificat de sexage ADN (ZZ / ZW) émis par GenDer Lab.
                </p>

                <div class="pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
                    <a href="{{ url('/') }}" class="text-cyan-300 hover:underline font-semibold">Retour à l'accueil</a>
                    <a href="{{ route('login') }}" class="text-slate-300 hover:text-white font-semibold">Espace Client / Labo</a>
                </div>
            </div>
        </div>
    </body>
</html>

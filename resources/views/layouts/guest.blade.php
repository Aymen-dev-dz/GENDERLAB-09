<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Portail GenDer Lab — Authentification' }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-inter antialiased hero-bg min-h-screen flex items-center justify-center p-4 sm:p-8 relative overflow-x-hidden">
        <!-- Ambient Glow -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden">
            <div class="absolute -top-24 left-1/4 w-96 h-96 bg-cyan-500/15 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 right-1/4 w-96 h-96 bg-indigo-500/20 rounded-full blur-3xl"></div>
        </div>

        <div class="w-full max-w-md relative z-10 my-6">
            <!-- Brand Header -->
            <div class="text-center mb-6">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                    <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center shadow-xl border border-white/20 group-hover:scale-105 transition">
                        <img src="{{ asset('images/logo.png') }}" alt="GenDer Lab" class="w-8 h-8 object-contain">
                    </div>
                    <div class="text-left">
                        <div class="font-outfit font-black text-2xl text-white tracking-tight leading-none">GenDer <span class="text-cyan-300">Lab</span></div>
                        <div class="text-[10px] font-bold text-cyan-200/75 uppercase tracking-widest mt-1">Sexage Moléculaire Aviaire</div>
                    </div>
                </a>
            </div>

            <!-- Unified Auth Card -->
            <div class="bg-slate-950/85 backdrop-blur-xl border border-white/15 rounded-3xl p-7 sm:p-9 shadow-2xl">
                {{ $slot }}
            </div>

            <!-- Footer Links -->
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 px-2 text-xs text-slate-300/80">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 hover:text-cyan-300 transition font-semibold">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Retour au site
                </a>
                <a href="{{ route('verify.index') }}" class="text-cyan-300 hover:underline font-semibold">
                    Vérifier un certificat QR
                </a>
            </div>

            <p class="text-center mt-5 text-white/35 text-[11px]">
                © {{ date('Y') }} GenDer Lab Algérie • Plateforme sécurisée
            </p>
        </div>
    </body>
</html>

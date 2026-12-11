<!DOCTYPE html>
<html lang="fr" class="scroll-smooth overflow-x-clip">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GenDer Lab — Sexage Moléculaire &amp; Détection Pathogènes</title>
    <meta name="description" content="Plateforme de sexage moléculaire ADN pour oiseaux et espèces monomorphes. Analyse PCR en Algérie, bilan sanitaire pathogènes et certificat vérifiable par QR code en 24 à 72h.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }

        .lab-backdrop {
            background-color: #030914;
            background-image:
                radial-gradient(circle at 82% 16%, rgba(34, 211, 238, 0.18), transparent 40%),
                radial-gradient(circle at 12% 84%, rgba(16, 193, 111, 0.14), transparent 36%),
                linear-gradient(to right, rgba(148, 163, 184, 0.04) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(148, 163, 184, 0.04) 1px, transparent 1px);
            background-size: auto, auto, 56px 56px, 56px 56px;
        }

        .surface-glass {
            background: rgba(10, 22, 40, 0.72);
            backdrop-filter: blur(20px) saturate(160%);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }

        .gradient-accent {
            background: linear-gradient(125deg, #4de12f 0%, #22d3ee 52%, #38bdf8 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Hero load choreography */
        @keyframes heroFadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .hero-animate {
            opacity: 0;
            animation: heroFadeUp 0.75s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .hero-delay-1 { animation-delay: 80ms; }
        .hero-delay-2 { animation-delay: 160ms; }
        .hero-delay-3 { animation-delay: 240ms; }
        .hero-delay-4 { animation-delay: 320ms; }
        .hero-delay-5 { animation-delay: 200ms; }

        /* Ambient biological glow drift */
        @keyframes orbFloat {
            0%, 100% { transform: translate3d(0, 0, 0) scale(1); }
            50% { transform: translate3d(18px, -22px, 0) scale(1.06); }
        }
        .orb-drift {
            animation: orbFloat 11s ease-in-out infinite;
        }
        .orb-drift-slow {
            animation: orbFloat 15s ease-in-out infinite reverse;
        }

        /* Subtle Ken Burns zoom on active carousel image */
        @keyframes kenBurns {
            from { transform: scale(1); }
            to { transform: scale(1.07); }
        }
        .ken-burns {
            animation: kenBurns 6.5s ease-out forwards;
        }

        /* Scroll reveal with gentle 3D perspective */
        [data-reveal] {
            opacity: 0;
            transform: perspective(1000px) translate3d(0, 26px, 0) rotateX(4deg) scale(0.985);
            transition: opacity 0.72s cubic-bezier(0.16, 1, 0.3, 1), transform 0.72s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: transform, opacity;
        }
        [data-reveal].is-visible {
            opacity: 1;
            transform: perspective(1000px) translate3d(0, 0, 0) rotateX(0deg) scale(1);
        }

        /* 3D Perspective Stage & Interactive Mouse Tilt */
        .stage-3d {
            perspective: 1200px;
        }
        .tilt-3d {
            transform-style: preserve-3d;
            transform: perspective(1200px) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg)) translateZ(0);
            transition: transform 0.55s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.45s ease, border-color 0.35s ease;
            will-change: transform;
        }
        .tilt-3d.is-tilting {
            transition: transform 0.08s linear, box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .tilt-depth-sm {
            transform: translateZ(18px);
        }
        .tilt-depth-md {
            transform: translateZ(28px);
        }
        .spotlight-3d {
            position: relative;
        }
        .spotlight-3d::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: inherit;
            pointer-events: none;
            z-index: 15;
            opacity: 0;
            transition: opacity 0.35s ease;
            background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(34, 211, 238, 0.14), transparent 65%);
        }
        .spotlight-3d:hover::before {
            opacity: 1;
        }

        /* 3D Floating DNA Double Helix Rungs */
        @keyframes dnaSpin3d {
            0% { transform: rotateY(0deg) translateZ(0); }
            100% { transform: rotateY(360deg) translateZ(0); }
        }
        .dna-helix-3d {
            transform-style: preserve-3d;
            perspective: 800px;
        }
        .dna-rung {
            transform-style: preserve-3d;
            animation: dnaSpin3d 7s linear infinite;
            animation-delay: calc(var(--i, 0) * -0.45s);
        }

        /* Card elevation & specular border */
        .service-card {
            position: relative;
            transition: transform 0.45s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.35s ease, box-shadow 0.45s ease;
        }
        .service-card:hover {
            box-shadow: 0 32px 72px -24px rgba(34, 211, 238, 0.28);
        }

        /* Tactile Magnetic 3D Buttons */
        .btn-3d-primary {
            position: relative;
            overflow: hidden;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.48),
                0 12px 30px -10px rgba(34, 211, 238, 0.42);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.28s ease, filter 0.25s ease;
        }
        .btn-3d-primary:hover {
            transform: translateY(-2px) scale(1.015);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.65),
                0 20px 38px -12px rgba(34, 211, 238, 0.58);
        }
        .btn-3d-primary:active {
            transform: translateY(1px) scale(0.985);
            box-shadow: 0 6px 16px -6px rgba(34, 211, 238, 0.35);
        }

        .btn-3d-glass {
            position: relative;
            overflow: hidden;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.25s ease, border-color 0.25s ease, box-shadow 0.28s ease;
        }
        .btn-3d-glass:hover {
            transform: translateY(-2px);
            border-color: rgba(34, 211, 238, 0.45);
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.22), 0 14px 28px -14px rgba(34, 211, 238, 0.3);
        }
        .btn-3d-glass:active {
            transform: translateY(1px) scale(0.985);
        }

        /* Smooth FAQ grid-rows collapse */
        .faq-panel {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.32s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .faq-panel.is-open {
            grid-template-rows: 1fr;
        }
        .faq-panel > div {
            overflow: hidden;
        }

        /* Photo clarity polish */
        .photo-crisp {
            filter: contrast(1.04) saturate(1.06) brightness(1.02);
        }

        /* Accessible skip link */
        .skip-link {
            position: fixed;
            top: 0.75rem;
            left: 0.75rem;
            z-index: 70;
            transform: translateY(-220%);
            transition: transform 0.18s ease;
        }
        .skip-link:focus {
            transform: translateY(0);
        }

        /* Navbar CTA specular sweep */
        .nav-cta-shine {
            position: relative;
            overflow: hidden;
        }
        .nav-cta-shine::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-120%) skewX(-20deg);
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.28), transparent);
            transition: transform 0.65s ease;
        }
        .nav-cta-shine:hover::after {
            transform: translateX(120%) skewX(-20deg);
        }

        @media (prefers-reduced-motion: reduce) {
            html { scroll-behavior: auto; }
            .hero-animate, [data-reveal] {
                opacity: 1 !important;
                transform: none !important;
                animation: none !important;
                transition: none !important;
            }
            .orb-drift, .orb-drift-slow, .ken-burns, .dna-rung {
                animation: none !important;
            }
            .tilt-3d {
                transform: none !important;
                transition: none !important;
            }
            .nav-cta-shine::after {
                display: none;
            }
        }
    </style>
</head>
<body class="font-sans bg-[#030914] text-slate-200 antialiased overflow-x-clip selection:bg-cyan-400/25 selection:text-cyan-200"
      x-data="{
          mobileMenu: false,
          legalModal: null,
          lastModalTrigger: null,
          scrolled: false,
          scrollProgress: 0,
          activeSection: 'services',
          openLegal(type, el) {
              this.lastModalTrigger = el || document.activeElement;
              this.legalModal = type;
              this.$nextTick(() => this.$refs.modalClose?.focus());
          },
          closeLegal() {
              this.legalModal = null;
              this.$nextTick(() => this.lastModalTrigger?.focus());
          },
          updateScroll() {
              const y = window.scrollY || 0;
              this.scrolled = y > 24;
              const docH = document.documentElement.scrollHeight - window.innerHeight;
              this.scrollProgress = docH > 0 ? Math.min(100, Math.max(0, (y / docH) * 100)) : 0;
          }
      }"
      x-init="updateScroll()"
      @scroll.window="updateScroll()">

    <!-- Skip Link (WCAG 2.2) -->
    <a href="#main-content"
       class="skip-link px-4 py-2.5 rounded-xl bg-cyan-400 text-[#030914] font-bold text-sm shadow-xl focus:outline-none focus:ring-2 focus:ring-white">
        Aller au contenu principal
    </a>

    <!-- NAVIGATION -->
    <header class="sticky top-0 z-50 transition-all duration-300"
            :class="scrolled ? 'lg:pt-3 lg:px-6' : ''">
        <div class="relative mx-auto transition-all duration-300 backdrop-blur-2xl"
             :class="scrolled
                ? 'max-w-7xl bg-[#040D1C]/90 lg:rounded-2xl border-b lg:border border-cyan-400/25 shadow-[0_20px_50px_-15px_rgba(6,182,212,0.28)]'
                : 'w-full bg-[#030914]/75 border-b border-white/10'">

            <!-- Top luminous accent hairline -->
            <div class="h-[2px] w-full bg-gradient-to-r from-brand-400 via-cyan-400 to-bio-500 opacity-90 transition-all duration-300"
                 :class="scrolled ? 'lg:rounded-t-2xl' : ''"></div>

            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-[4.5rem] sm:h-20 flex items-center justify-between gap-4">
                <!-- Brand Logo -->
                <a href="/"
                   class="inline-flex items-center gap-3 shrink-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-xl group py-1">
                    <img src="{{ asset('images/logo.png') }}"
                         alt="GenDer Lab"
                         class="h-12 sm:h-14 w-auto object-contain drop-shadow-[0_0_16px_rgba(34,211,238,0.18)] transition-transform duration-300 group-hover:scale-[1.04]">
                </a>

                <!-- Centered Pill Navigation Dock (Desktop) -->
                @php
                    $navLinks = [
                        ['id' => 'services', 'label' => 'Services'],
                        ['id' => 'how', 'label' => 'Processus'],
                        ['id' => 'prelevement', 'label' => 'Prélèvement'],
                        ['id' => 'species', 'label' => 'Espèces'],
                        ['id' => 'faq', 'label' => 'FAQ'],
                        ['id' => 'contact', 'label' => 'Contact'],
                    ];
                @endphp
                <nav aria-label="Navigation principale"
                     class="hidden lg:flex items-center gap-1 p-1.5 rounded-full bg-white/[0.04] border border-white/10 backdrop-blur-md">
                    @foreach($navLinks as $link)
                        <a href="#{{ $link['id'] }}"
                           @click="activeSection = '{{ $link['id'] }}'"
                           :class="activeSection === '{{ $link['id'] }}'
                               ? 'bg-gradient-to-r from-cyan-500/20 to-emerald-500/15 text-cyan-200 border-cyan-400/35 shadow-[0_0_18px_rgba(34,211,238,0.18)]'
                               : 'text-slate-300 border-transparent hover:text-white hover:bg-white/[0.06]'"
                           class="px-3.5 py-1.5 rounded-full text-[13px] font-semibold border transition-all duration-200 whitespace-nowrap">
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Auth / Action Buttons (Desktop) -->
                <div class="hidden lg:flex items-center gap-2.5 shrink-0">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="nav-cta-shine btn-3d-primary inline-flex items-center gap-2 bg-gradient-to-r from-cyan-400 to-emerald-400 hover:from-cyan-300 hover:to-emerald-300 text-[#030914] font-extrabold text-sm px-5 py-2.5 rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#030914] whitespace-nowrap">
                            <span class="w-2 h-2 rounded-full bg-emerald-950 animate-pulse"></span>
                            Mon espace
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="btn-3d-glass inline-flex items-center gap-2 text-sm font-semibold text-slate-200 hover:text-white px-4 py-2 rounded-full border border-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 whitespace-nowrap">
                            <svg class="w-4 h-4 text-cyan-300" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            Connexion
                        </a>
                        <a href="{{ route('register') }}"
                           class="nav-cta-shine btn-3d-primary group inline-flex items-center gap-2 bg-gradient-to-r from-cyan-400 to-emerald-400 hover:from-cyan-300 hover:to-emerald-300 text-[#030914] font-extrabold text-sm px-5 py-2.5 rounded-full focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#030914] whitespace-nowrap">
                            S'inscrire
                            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-x-0.5" width="14" height="14" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endauth
                </div>

                <!-- Mobile / Tablet menu button -->
                <button type="button"
                        @click="mobileMenu = !mobileMenu"
                        :aria-expanded="mobileMenu.toString()"
                        aria-label="Ouvrir le menu"
                        class="lg:hidden inline-flex items-center gap-2 px-3 py-2 rounded-xl text-slate-200 hover:text-white bg-white/[0.04] hover:bg-white/10 border border-white/15 transition">
                    <span class="text-xs font-semibold tracking-wide" x-text="mobileMenu ? 'Fermer' : 'Menu'"></span>
                    <svg x-show="!mobileMenu" class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenu" x-cloak class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Scroll Progress Hairline -->
            <div class="h-[2px] w-full bg-white/[0.04] overflow-hidden"
                 :class="scrolled ? 'lg:rounded-b-2xl' : ''">
                <div class="h-full bg-gradient-to-r from-emerald-400 via-cyan-400 to-bio-500 transition-[width] duration-75 ease-out"
                     :style="'width: ' + scrollProgress + '%'"></div>
            </div>

            <!-- Mobile / Tablet drawer -->
            <div x-show="mobileMenu" x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="lg:hidden border-t border-white/10 bg-[#051022]/95 backdrop-blur-2xl px-4 py-5 space-y-4">
                <div class="grid grid-cols-2 gap-2.5">
                    @foreach($navLinks as $link)
                        <a @click="activeSection = '{{ $link['id'] }}'; mobileMenu = false"
                           href="#{{ $link['id'] }}"
                           :class="activeSection === '{{ $link['id'] }}'
                               ? 'bg-cyan-500/15 border-cyan-400/40 text-cyan-200'
                               : 'bg-white/[0.03] border-white/10 text-slate-200 hover:border-white/25'"
                           class="px-3.5 py-2.5 rounded-xl border text-sm font-semibold flex items-center justify-between transition">
                            <span>{{ $link['label'] }}</span>
                            <span class="w-1.5 h-1.5 rounded-full" :class="activeSection === '{{ $link['id'] }}' ? 'bg-cyan-400' : 'bg-white/20'"></span>
                        </a>
                    @endforeach
                </div>

                <div class="pt-3 border-t border-white/10 flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
                    <a href="tel:0669084702" class="inline-flex items-center justify-center gap-2 text-xs text-slate-300 hover:text-cyan-300 py-2 px-3 rounded-xl bg-white/[0.03] border border-white/10">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                        Labo Algérie · 0669 08 47 02
                    </a>
                    <div class="flex gap-2.5 flex-1 sm:flex-initial">
                        @auth
                            <a href="{{ route('dashboard') }}" class="w-full text-center bg-gradient-to-r from-cyan-500 to-bio-600 text-white font-semibold text-sm px-4 py-2.5 rounded-xl">Mon espace</a>
                        @else
                            <a href="{{ route('login') }}" class="flex-1 text-center border border-white/15 text-slate-200 font-semibold text-sm px-4 py-2.5 rounded-xl">Connexion</a>
                            <a href="{{ route('register') }}" class="flex-1 text-center bg-gradient-to-r from-cyan-500 to-bio-600 text-white font-semibold text-sm px-4 py-2.5 rounded-xl">S'inscrire</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main id="main-content" class="overflow-x-clip">
    <!-- HERO -->
    <section class="lab-backdrop relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-28">
        <!-- Ambient glow orbs -->
        <div class="pointer-events-none absolute -top-24 right-1/4 w-96 h-96 rounded-full bg-cyan-500/10 blur-[120px] orb-drift"></div>
        <div class="pointer-events-none absolute -bottom-24 left-10 w-80 h-80 rounded-full bg-emerald-500/10 blur-[110px] orb-drift-slow"></div>

        <div class="max-w-7xl mx-auto px-5 sm:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-10 items-center">
                <!-- Left Copy -->
                <div class="lg:col-span-6">
                    <div class="hero-animate hero-delay-1 inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-400/25 text-emerald-300 text-xs font-semibold mb-6">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Laboratoire de biologie moléculaire aviaire en Algérie
                    </div>

                    <h1 class="hero-animate hero-delay-2 font-outfit font-extrabold text-4xl sm:text-5xl xl:text-[3.5rem] text-white leading-[1.08] tracking-tight text-balance mb-6">
                        GenDer Lab, le laboratoire de
                        <span class="gradient-accent">sexage et diagnostic moléculaire</span>
                        de référence.
                    </h1>

                    <p class="hero-animate hero-delay-3 text-slate-300 text-base sm:text-lg leading-relaxed max-w-xl mb-8">
                        Déterminez le sexe génétique des espèces monomorphes et dépistez les principaux pathogènes aviaires à partir d'un simple prélèvement de plume, de sang ou de coquille.
                    </p>

                    <div class="hero-animate hero-delay-4 flex flex-wrap items-center gap-4 mb-10">
                        <a href="{{ auth()->check() ? route('client.submit') : route('register') }}"
                           class="nav-cta-shine btn-3d-primary group inline-flex items-center gap-2.5 bg-gradient-to-r from-cyan-400 to-emerald-400 hover:from-cyan-300 hover:to-emerald-300 text-[#030914] font-extrabold text-sm sm:text-base py-3.5 px-7 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#030914]">
                            Commencer mon analyse
                            <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="#how"
                           class="btn-3d-glass group inline-flex items-center gap-2 surface-glass text-slate-100 font-semibold text-sm sm:text-base py-3.5 px-7 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400">
                            <span>Voir le processus</span>
                            <svg class="w-4 h-4 text-cyan-300 transition-transform duration-300 group-hover:translate-y-0.5" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </a>
                    </div>

                    <!-- Consistent key metrics -->
                    <dl class="hero-animate hero-delay-4 grid grid-cols-2 gap-6 sm:gap-10 pt-8 border-t border-white/10 max-w-md tabular-nums">
                        <div>
                            <dt class="text-xs text-slate-400 font-medium">Précision PCR</dt>
                            <dd class="font-outfit font-extrabold text-2xl sm:text-3xl text-emerald-400 mt-1">99,9%</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-slate-400 font-medium">Délai certificat</dt>
                            <dd class="font-outfit font-extrabold text-2xl sm:text-3xl text-cyan-300 mt-1">24–72 h</dd>
                        </div>
                    </dl>
                </div>

                <!-- Right Hero Showcase Carousel (3D Perspective & Interactive Tilt) -->
                <div class="lg:col-span-6 hero-animate hero-delay-5 stage-3d relative"
                     x-data="{
                        active: 0,
                        paused: false,
                        userPaused: false,
                        progress: 0,
                        duration: 4800,
                        slides: [
                            { src: '{{ asset('images/hero/photo_2026-06-20_12-45-18.jpg') }}?v=hd', caption: 'Amazone à nuque jaune · Sexage ADN', tag: 'Psittacidae' },
                            { src: '{{ asset('images/hero/photo_2026-06-20_12-45-33.jpg') }}?v=hd', caption: 'Rapace · Identification moléculaire', tag: 'Accipitridae' },
                            { src: '{{ asset('images/hero/photo_2026-06-20_12-45-40.jpg') }}?v=hd', caption: 'Flamant rose · Diagnostic aviaire', tag: 'Phoenicopteridae' },
                            { src: '{{ asset('images/hero/photo_2026-06-20_12-46-01.jpg') }}?v=hd', caption: 'Ara bleu et or · Certificat QR', tag: 'Ara ararauna' }
                        ],
                        next() { this.active = (this.active + 1) % this.slides.length; this.progress = 0; },
                        prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length; this.progress = 0; },
                        goTo(i) { this.active = i; this.progress = 0; },
                        togglePause() { this.userPaused = !this.userPaused; },
                        init() {
                            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                                this.userPaused = true;
                            }
                            const stepMs = 80;
                            setInterval(() => {
                                if (this.paused || this.userPaused) return;
                                this.progress += (stepMs / this.duration) * 100;
                                if (this.progress >= 100) this.next();
                            }, stepMs);
                        }
                     }"
                     @mouseenter="paused = true"
                     @mouseleave="paused = false"
                     @focusin="paused = true"
                     @focusout="paused = false">

                    <!-- Subtle 3D Rotating DNA Helix Accent -->
                    <div aria-hidden="true" class="hidden xl:flex flex-col gap-3.5 pointer-events-none absolute -right-5 top-10 w-14 opacity-45 dna-helix-3d z-0">
                        @for($r = 0; $r < 12; $r++)
                            <div class="dna-rung flex items-center justify-between w-full" style="--i: {{ $r }};">
                                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_10px_rgba(34,211,238,0.8)]"></span>
                                <span class="h-[1.5px] flex-1 mx-1 bg-gradient-to-r from-cyan-400/60 to-emerald-400/60"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-[0_0_10px_rgba(52,211,153,0.8)]"></span>
                            </div>
                        @endfor
                    </div>

                    <div role="region" aria-roledescription="carrousel" aria-label="Espèces aviaires analysées"
                         data-tilt="5"
                         class="tilt-3d spotlight-3d relative rounded-[2rem] overflow-hidden border border-white/15 hover:border-cyan-400/40 bg-[#071224] shadow-[0_40px_100px_-30px_rgba(6,182,212,0.38)] h-[500px] sm:h-[580px] max-w-lg mx-auto group z-10">
                        <template x-for="(slide, index) in slides" :key="index">
                            <div x-show="active === index"
                                 x-transition:enter="transition duration-700 ease-out"
                                 x-transition:enter-start="opacity-0 scale-105"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition duration-500 ease-in"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="absolute inset-0">
                                <img :src="slide.src"
                                     :alt="slide.caption"
                                     :fetchpriority="index === 0 ? 'high' : 'auto'"
                                     decoding="async"
                                     :class="active === index ? 'ken-burns' : ''"
                                     class="w-full h-full object-cover object-top photo-crisp">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#030914] via-[#030914]/15 to-transparent"></div>
                            </div>
                        </template>

                        <!-- Top bar -->
                        <div class="tilt-depth-sm absolute top-4 left-4 right-4 flex items-center justify-between gap-2 z-20">
                            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#030914]/85 backdrop-blur-md border border-white/15 text-xs font-medium text-slate-100 min-w-0">
                                <span class="font-mono text-[10px] uppercase tracking-wider text-cyan-300 shrink-0" x-text="slides[active].tag"></span>
                                <span class="text-white/30 shrink-0" aria-hidden="true">•</span>
                                <span class="truncate" x-text="slides[active].caption"></span>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <button type="button" @click="togglePause()"
                                        :aria-pressed="userPaused.toString()"
                                        :aria-label="userPaused ? 'Reprendre le diaporama' : 'Mettre en pause le diaporama'"
                                        class="w-9 h-9 rounded-full bg-[#030914]/85 hover:bg-cyan-400 hover:text-[#030914] hover:scale-110 active:scale-90 border border-white/15 text-white flex items-center justify-center backdrop-blur-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                                    <svg x-show="!userPaused" class="w-3.5 h-3.5" width="14" height="14" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
                                    <svg x-show="userPaused" x-cloak class="w-3.5 h-3.5" width="14" height="14" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </button>
                                <button type="button" @click="prev()" aria-label="Image précédente"
                                        class="w-9 h-9 rounded-full bg-[#030914]/85 hover:bg-cyan-400 hover:text-[#030914] hover:scale-110 active:scale-90 border border-white/15 text-white flex items-center justify-center backdrop-blur-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                                    <svg class="w-4 h-4" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button type="button" @click="next()" aria-label="Image suivante"
                                        class="w-9 h-9 rounded-full bg-[#030914]/85 hover:bg-cyan-400 hover:text-[#030914] hover:scale-110 active:scale-90 border border-white/15 text-white flex items-center justify-center backdrop-blur-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                                    <svg class="w-4 h-4" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Bottom Info Card + Dots -->
                        <div class="tilt-depth-md absolute left-4 right-4 bottom-5 z-20 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                            <div class="p-4 sm:p-5 rounded-2xl bg-[#030914]/85 backdrop-blur-xl border border-white/15 max-w-md shadow-2xl">
                                <div class="flex items-center gap-3 mb-2">
                                    <div class="w-10 h-10 rounded-xl bg-emerald-500/15 border border-emerald-400/25 flex items-center justify-center text-emerald-300 text-base font-bold shrink-0">
                                        ♂/♀
                                    </div>
                                    <div>
                                        <div class="text-white font-bold text-sm sm:text-base">Certificat vérifiable par QR Code</div>
                                        <div class="text-cyan-300 text-xs font-medium">Plumes · Sang · Coquille</div>
                                    </div>
                                </div>
                                <p class="text-slate-300 text-xs sm:text-sm leading-relaxed">
                                    Suivez chaque étape depuis votre espace client et téléchargez votre rapport PDF authentifié.
                                </p>
                            </div>

                            <div class="flex items-center gap-1 self-end">
                                <template x-for="(slide, index) in slides" :key="index">
                                    <button type="button" @click="goTo(index)"
                                            :aria-label="'Afficher diapositive ' + (index + 1)"
                                            :aria-current="active === index ? 'true' : 'false'"
                                            class="min-w-[24px] min-h-[24px] flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-full cursor-pointer">
                                        <span :class="active === index ? 'bg-cyan-400 w-6' : 'bg-white/35 w-2 hover:bg-white/70'"
                                              class="h-2 rounded-full transition-all duration-300 block"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Auto-advance progress bar -->
                        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-white/10 z-20">
                            <div class="h-full bg-gradient-to-r from-brand-400 via-cyan-400 to-bio-500 transition-[width] duration-75 ease-linear"
                                 :style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TRUST BAR -->
    <section class="border-y border-white/10 bg-[#061224]">
        <div data-reveal class="max-w-7xl mx-auto px-5 sm:px-8 py-5 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm text-slate-300">
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                </span>
                <span>Protocole PCR CHD1 validé scientifiquement</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-cyan-500/15 text-cyan-400 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </span>
                <span>Authentification en ligne par QR Code unique</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-8 h-8 rounded-lg bg-bio-500/15 text-bio-300 flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <span>Analyses réalisées 100% localement en Algérie</span>
            </div>
        </div>
    </section>

    <!-- SERVICES -->
    <section id="services" class="scroll-mt-24 py-20 lg:py-24 bg-[#030914]">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div data-reveal class="max-w-2xl mb-14">
                <p class="text-cyan-400 text-xs font-bold uppercase tracking-[0.2em] mb-3">Nos expertises</p>
                <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight text-balance">
                    La génétique aviaire de nouvelle génération
                </h2>
                <p class="text-slate-400 text-base sm:text-lg mt-4 leading-relaxed">
                    Du sexage moléculaire à la détection de pathogènes, GenDer Lab centralise vos analyses avec des protocoles rigoureux et des résultats exploitables rapidement.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7 stage-3d">
                <!-- Service 1 -->
                <article data-reveal data-tilt="4" style="transition-delay: 40ms"
                         class="service-card tilt-3d spotlight-3d group rounded-3xl overflow-hidden bg-[#0A1628] border border-white/10 hover:border-emerald-400/45 flex flex-col">
                    <div class="h-60 overflow-hidden relative">
                        <img src="{{ asset('images/service_sexage.png') }}" alt="Sexage Moléculaire ADN"
                             loading="lazy" decoding="async"
                             class="w-full h-full object-cover object-center photo-crisp group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628] via-[#0A1628]/25 to-transparent"></div>
                        <h3 class="absolute bottom-5 left-6 text-white font-outfit font-bold text-2xl">Sexage Moléculaire</h3>
                    </div>
                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-slate-300 text-sm leading-relaxed mb-5">
                                Identification fiable du sexe (♂ ZZ / ♀ ZW) chez les espèces monomorphes et les jeunes oiseaux avant plumage adulte, sans méthode invasive.
                            </p>
                            <ul class="space-y-2 text-xs text-slate-400 mb-6">
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Amplification PCR des gènes CHD1-Z / CHD1-W</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>Certificat PDF signé et vérifiable par QR</li>
                            </ul>
                        </div>
                        <div class="inline-flex items-center gap-2 text-emerald-400 font-semibold text-xs">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            Résultats sous 24–72 h
                        </div>
                    </div>
                </article>

                <!-- Service 2 -->
                <article data-reveal data-tilt="4" style="transition-delay: 120ms"
                         class="service-card tilt-3d spotlight-3d group rounded-3xl overflow-hidden bg-[#0A1628] border border-white/10 hover:border-cyan-400/45 flex flex-col">
                    <div class="h-60 overflow-hidden relative">
                        <img src="{{ asset('images/service_pathogenes.png') }}" alt="Bilan Sanitaire et Détection de Pathogènes"
                             loading="lazy" decoding="async"
                             class="w-full h-full object-cover object-center photo-crisp group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628] via-[#0A1628]/25 to-transparent"></div>
                        <h3 class="absolute bottom-5 left-6 text-white font-outfit font-bold text-2xl">Bilan Sanitaire</h3>
                    </div>
                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-slate-300 text-sm leading-relaxed mb-5">
                                Dépistage moléculaire ciblé des agents infectieux majeurs en élevage aviaire afin de sécuriser vos quarantaines et introductions.
                            </p>
                            <ul class="space-y-2 text-xs text-slate-400 mb-6">
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>Circovirus (PBFD), Polyomavirus, Chlamydia</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-cyan-400"></span>Détection précoce même chez les porteurs sains</li>
                            </ul>
                        </div>
                        <div class="inline-flex items-center gap-2 text-cyan-300 font-semibold text-xs">
                            <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                            Contrôle sanitaire complet
                        </div>
                    </div>
                </article>

                <!-- Service 3 -->
                <article data-reveal data-tilt="4" style="transition-delay: 200ms"
                         class="service-card tilt-3d spotlight-3d group rounded-3xl overflow-hidden bg-[#0A1628] border border-white/10 hover:border-bio-400/45 flex flex-col">
                    <div class="h-60 overflow-hidden relative">
                        <img src="{{ asset('images/service_parente.jpg') }}" alt="Tests de Parenté Aviaire"
                             loading="lazy" decoding="async"
                             class="w-full h-full object-cover object-center photo-crisp group-hover:scale-105 transition-transform duration-700 ease-out">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#0A1628] via-[#0A1628]/25 to-transparent"></div>
                        <h3 class="absolute bottom-5 left-6 text-white font-outfit font-bold text-2xl">Tests de Parenté</h3>
                    </div>
                    <div class="p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-slate-300 text-sm leading-relaxed mb-5">
                                Confirmez les filiations, prévenez la consanguinité et valorisez la traçabilité génétique de vos lignées reproductrices.
                            </p>
                            <ul class="space-y-2 text-xs text-slate-400 mb-6">
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-bio-400"></span>Empreinte génétique &amp; vérification de couple</li>
                                <li class="flex items-center gap-2"><span class="w-1.5 h-1.5 rounded-full bg-bio-400"></span>Dossier exploitable pour éleveurs &amp; cession</li>
                            </ul>
                        </div>
                        <div class="inline-flex items-center gap-2 text-bio-300 font-semibold text-xs">
                            <span class="w-2 h-2 rounded-full bg-bio-400"></span>
                            Rapport clair et exploitable
                        </div>
                    </div>
                </article>
            </div>

            <!-- Interactive PCR Electrophoresis Decoder (Biotech Storytelling) -->
            <div data-reveal
                 x-data="{ sexMode: 'female' }"
                 class="mt-10 rounded-3xl bg-[#0A1628] border border-white/10 p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-5">
                    <div class="rounded-2xl overflow-hidden border border-white/15 aspect-[4/3] bg-[#030914] relative">
                        <img src="{{ asset('images/hero_pcr_gel.jpg') }}" alt="Gel d'électrophorèse PCR GenDer Lab"
                             loading="lazy" decoding="async"
                             class="w-full h-full object-cover object-center photo-crisp">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#030914]/85 via-transparent to-transparent"></div>
                        <span class="absolute bottom-3 left-3 font-mono text-[11px] px-2.5 py-1 rounded-full bg-[#030914]/85 border border-cyan-400/30 text-cyan-300">
                            LECTURE PCR · GÈNE CHD1
                        </span>
                    </div>
                </div>
                <div class="lg:col-span-7">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                        <div>
                            <p class="text-cyan-400 text-xs font-bold uppercase tracking-[0.2em] mb-1">Preuve scientifique</p>
                            <h3 class="font-outfit font-bold text-2xl text-white">Comment interprétons-nous le sexe sur gel ?</h3>
                        </div>
                        <div class="inline-flex p-1 rounded-xl bg-[#030914] border border-white/10 self-start">
                            <button type="button" @click="sexMode = 'female'"
                                    :aria-pressed="(sexMode === 'female').toString()"
                                    :class="sexMode === 'female' ? 'bg-emerald-400 text-[#030914] font-bold' : 'text-slate-300 hover:text-white'"
                                    class="px-3.5 py-1.5 rounded-lg text-xs transition cursor-pointer">♀ Femelle (ZW)</button>
                            <button type="button" @click="sexMode = 'male'"
                                    :aria-pressed="(sexMode === 'male').toString()"
                                    :class="sexMode === 'male' ? 'bg-cyan-400 text-[#030914] font-bold' : 'text-slate-300 hover:text-white'"
                                    class="px-3.5 py-1.5 rounded-lg text-xs transition cursor-pointer">♂ Mâle (ZZ)</button>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#030914] border border-white/10 p-5 space-y-4">
                        <div class="flex items-center justify-between text-xs text-slate-400 font-mono">
                            <span x-text="sexMode === 'female' ? 'PROFIL HÉTÉROGAMÉTIQUE · 2 BANDES' : 'PROFIL HOMOGAMÉTIQUE · 1 BANDE'"></span>
                            <span class="px-2.5 py-0.5 rounded-full font-semibold"
                                  :class="sexMode === 'female' ? 'bg-emerald-500/15 text-emerald-300' : 'bg-cyan-500/15 text-cyan-300'"
                                  x-text="sexMode === 'female' ? '♀ FEMELLE CERTIFIÉE' : '♂ MÂLE CERTIFIÉ'"></span>
                        </div>

                        <!-- Gel band visual -->
                        <div class="space-y-3 py-2">
                            <div class="flex items-center gap-4">
                                <span class="font-mono text-xs text-cyan-300 w-20 shrink-0">CHD1-Z</span>
                                <div class="flex-1 h-3 rounded-full bg-white/[0.04] overflow-hidden flex items-center px-2">
                                    <div class="h-1.5 w-3/4 rounded-full bg-gradient-to-r from-cyan-400 to-sky-400 shadow-[0_0_12px_rgba(34,211,238,0.6)]"></div>
                                </div>
                                <span class="font-mono text-[11px] text-slate-400 w-16 text-right">Présente</span>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="font-mono text-xs w-20 shrink-0" :class="sexMode === 'female' ? 'text-emerald-300' : 'text-slate-500'">CHD1-W</span>
                                <div class="flex-1 h-3 rounded-full bg-white/[0.04] overflow-hidden flex items-center px-2">
                                    <div class="h-1.5 rounded-full transition-all duration-300"
                                         :class="sexMode === 'female' ? 'w-3/5 bg-gradient-to-r from-emerald-400 to-teal-300 shadow-[0_0_12px_rgba(52,211,153,0.6)] opacity-100' : 'w-0 opacity-0'"></div>
                                </div>
                                <span class="font-mono text-[11px] w-16 text-right"
                                      :class="sexMode === 'female' ? 'text-emerald-300' : 'text-slate-500'"
                                      x-text="sexMode === 'female' ? 'Présente' : 'Absente'"></span>
                            </div>
                        </div>

                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed"
                           x-text="sexMode === 'female'
                               ? 'Chez les oiseaux, la femelle porte deux chromosomes sexuels distincts (Z et W) : l’électrophorèse révèle clairement deux bandes d’amplification.'
                               : 'Le mâle possède deux chromosomes identiques (ZZ) : l’amplification ne produit qu’une seule bande correspondant au marqueur CHD1-Z.'">
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PROCESSUS EN 4 ÉTAPES + CARROUSEL LABO -->
    <section id="how" class="scroll-mt-24 py-20 lg:py-24 bg-[#071224] border-t border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8"
             x-data="{
                active: 0,
                paused: false,
                userPaused: false,
                progress: 0,
                duration: 4000,
                photos: [
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-49-16.jpg') }}', label: 'Préparation enzymatique (Protéinase K)', step: 2 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-49-26.jpg') }}', label: 'Pipetage de précision en microtube', step: 2 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-49-32.jpg') }}', label: 'Contrôle optique au microscope Zeiss', step: 1 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-49-40.jpg') }}', label: 'Dépôt sur gel d’électrophorèse', step: 2 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-49-47.jpg') }}', label: 'Extraction et purification de l’ADN', step: 2 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-49-55.jpg') }}', label: 'Préparation des amorces PCR', step: 2 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-50-01.jpg') }}', label: 'Manipulation stérile au laboratoire', step: 1 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-50-11.jpg') }}', label: 'Traçabilité des échantillons par Bio-ID', step: 0 },
                    { src: '{{ asset('images/etape/photo_2026-06-20_19-50-18.jpg') }}', label: 'Amplification sur thermocycleur PCR', step: 3 }
                ],
                next() { this.active = (this.active + 1) % this.photos.length; this.progress = 0; },
                prev() { this.active = (this.active - 1 + this.photos.length) % this.photos.length; this.progress = 0; },
                goTo(i) { this.active = i; this.progress = 0; },
                togglePause() { this.userPaused = !this.userPaused; },
                jumpStep(stepIdx) {
                    const idx = this.photos.findIndex(p => p.step === stepIdx);
                    if (idx !== -1) this.goTo(idx);
                },
                init() {
                    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        this.userPaused = true;
                    }
                    const tick = 80;
                    setInterval(() => {
                        if (this.paused || this.userPaused) return;
                        this.progress += (tick / this.duration) * 100;
                        if (this.progress >= 100) this.next();
                    }, tick);
                }
             }">
            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <p class="text-cyan-400 text-xs font-bold uppercase tracking-[0.2em] mb-3">Processus simplifié</p>
                <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight text-balance">
                    Votre analyse en 4 étapes
                </h2>
                <p class="text-slate-400 text-base sm:text-lg mt-4 leading-relaxed">
                    De la déclaration de l'échantillon au certificat validé par notre biologiste, chaque phase est suivie en temps réel.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Interactive Steps list -->
                @php
                    $steps = [
                        ['num' => '01', 'title' => 'Inscription & Bio-ID unique', 'desc' => 'Enregistrez votre oiseau (espèce, bague, type de prélèvement) et obtenez automatiquement un code QR de suivi.'],
                        ['num' => '02', 'title' => 'Prélèvement & pré-contrôle photo', 'desc' => 'Prélevez plumes, goutte de sang ou membrane de coquille sans déplacer l\'oiseau, puis joignez une photo de vérification si besoin.'],
                        ['num' => '03', 'title' => 'Extraction & amplification PCR', 'desc' => 'Au laboratoire, l\'ADN est extrait puis amplifié avec le jeu d\'amorces spécifique à la famille de l\'espèce et analysé sur gel.'],
                        ['num' => '04', 'title' => 'Certificat PDF authentifié', 'desc' => 'Téléchargez votre rapport officiel dès validation. Tout acheteur peut en vérifier l\'authenticité en scannant le QR code.'],
                    ];
                @endphp
                <div data-reveal class="lg:col-span-6 space-y-4">
                    @foreach($steps as $sIdx => $step)
                        <button type="button"
                                @click="jumpStep({{ $sIdx }})"
                                @mouseenter="paused = true; jumpStep({{ $sIdx }})"
                                @mouseleave="paused = false"
                                :class="photos[active].step === {{ $sIdx }}
                                    ? 'border-cyan-400/60 bg-[#0D1E38] shadow-[0_18px_40px_-15px_rgba(34,211,238,0.28)] translate-x-1'
                                    : 'border-white/10 bg-[#0A1628] hover:border-cyan-400/45 hover:bg-[#0E2240] hover:-translate-y-1 hover:translate-x-1.5 hover:shadow-[0_18px_40px_-15px_rgba(34,211,238,0.22)]'"
                                class="group spotlight-3d relative overflow-hidden w-full text-left p-5 rounded-2xl border flex gap-5 items-start transition-all duration-300 ease-out focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                            <!-- Left animated accent bar -->
                            <span aria-hidden="true"
                                  :class="photos[active].step === {{ $sIdx }} ? 'opacity-100 scale-y-100' : 'opacity-0 scale-y-50 group-hover:opacity-100 group-hover:scale-y-100'"
                                  class="absolute left-0 top-3 bottom-3 w-1 rounded-r-full bg-gradient-to-b from-[#4de12f] via-cyan-400 to-blue-500 transition-all duration-300 origin-center"></span>

                            <div :class="photos[active].step === {{ $sIdx }}
                                    ? 'bg-cyan-400 text-[#030914] border-cyan-300 shadow-lg shadow-cyan-400/30 scale-105'
                                    : 'bg-cyan-500/15 text-cyan-300 border-cyan-400/25 group-hover:bg-cyan-400 group-hover:text-[#030914] group-hover:border-cyan-300 group-hover:scale-110 group-hover:shadow-lg group-hover:shadow-cyan-400/30'"
                                 class="w-12 h-12 rounded-xl border flex items-center justify-center font-outfit font-extrabold text-lg tabular-nums shrink-0 transition-all duration-300">
                                {{ $step['num'] }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 mb-1">
                                    <h3 :class="photos[active].step === {{ $sIdx }} ? 'text-cyan-200' : 'text-white group-hover:text-cyan-200'"
                                        class="font-outfit font-bold text-lg transition-colors duration-300">
                                        {{ $step['title'] }}
                                    </h3>
                                    <svg :class="photos[active].step === {{ $sIdx }} ? 'opacity-100 translate-x-0 text-cyan-300' : 'opacity-0 -translate-x-2 text-cyan-300 group-hover:opacity-100 group-hover:translate-x-0'"
                                         class="w-4 h-4 shrink-0 transition-all duration-300"
                                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                    </svg>
                                </div>
                                <p class="text-slate-400 group-hover:text-slate-300 text-sm leading-relaxed transition-colors duration-300">{{ $step['desc'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>

                <!-- Real Lab Photo Carousel (portrait 4:5 matching natural vertical lab photos) -->
                <div data-reveal style="transition-delay: 120ms"
                     class="lg:col-span-6 w-full max-w-md mx-auto"
                     @mouseenter="paused = true"
                     @mouseleave="paused = false"
                     @focusin="paused = true"
                     @focusout="paused = false">
                    <div role="region" aria-roledescription="carrousel" aria-label="Photos du laboratoire"
                         class="relative rounded-3xl overflow-hidden shadow-[0_30px_90px_-30px_rgba(6,182,212,0.28)] border border-white/15 aspect-[4/5] bg-[#030914]">
                        <template x-for="(photo, index) in photos" :key="index">
                            <div x-show="active === index"
                                 x-transition:enter="transition duration-700 ease-out"
                                 x-transition:enter-start="opacity-0"
                                 x-transition:enter-end="opacity-100"
                                 x-transition:leave="transition duration-500 ease-in"
                                 x-transition:leave-start="opacity-100"
                                 x-transition:leave-end="opacity-0"
                                 class="absolute inset-0">
                                <img :src="photo.src"
                                     :alt="photo.label"
                                     loading="lazy" decoding="async"
                                     :class="active === index ? 'ken-burns' : ''"
                                     class="w-full h-full object-cover object-center photo-crisp">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#030914] via-transparent to-[#030914]/35"></div>
                            </div>
                        </template>

                        <!-- Controls -->
                        <div class="absolute top-4 left-4 right-4 flex items-center justify-between z-20">
                            <span class="font-mono text-xs tabular-nums px-3 py-1 rounded-full bg-[#030914]/85 border border-white/15 text-slate-200 backdrop-blur-md"
                                  x-text="'LABO · ' + (active + 1) + ' / ' + photos.length"></span>
                            <div class="flex gap-1.5">
                                <button type="button" @click="togglePause()"
                                        :aria-pressed="userPaused.toString()"
                                        :aria-label="userPaused ? 'Reprendre le diaporama laboratoire' : 'Mettre en pause le diaporama laboratoire'"
                                        class="w-9 h-9 rounded-full bg-[#030914]/85 hover:bg-cyan-400 hover:text-[#030914] border border-white/15 text-white flex items-center justify-center backdrop-blur-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                                    <svg x-show="!userPaused" class="w-3.5 h-3.5" width="14" height="14" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M6 5h4v14H6zm8 0h4v14h-4z"/></svg>
                                    <svg x-show="userPaused" x-cloak class="w-3.5 h-3.5" width="14" height="14" aria-hidden="true" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                </button>
                                <button type="button" @click="prev()" aria-label="Photo précédente"
                                        class="w-9 h-9 rounded-full bg-[#030914]/85 hover:bg-cyan-400 hover:text-[#030914] border border-white/15 text-white flex items-center justify-center backdrop-blur-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                                    <svg class="w-4 h-4" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                </button>
                                <button type="button" @click="next()" aria-label="Photo suivante"
                                        class="w-9 h-9 rounded-full bg-[#030914]/85 hover:bg-cyan-400 hover:text-[#030914] border border-white/15 text-white flex items-center justify-center backdrop-blur-md transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                                    <svg class="w-4 h-4" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </button>
                            </div>
                        </div>

                        <!-- Bottom caption & Dots -->
                        <div class="absolute left-5 right-5 bottom-5 flex flex-col gap-2.5 z-20">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs sm:text-sm font-semibold text-white drop-shadow" x-text="photos[active].label"></span>
                            </div>
                            <div class="flex gap-0.5 flex-wrap">
                                <template x-for="(photo, index) in photos" :key="index">
                                    <button type="button" @click="goTo(index)"
                                            :aria-label="'Image ' + (index + 1)"
                                            :aria-current="active === index ? 'true' : 'false'"
                                            class="min-w-[24px] min-h-[24px] flex items-center justify-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded-full cursor-pointer">
                                        <span :class="active === index ? 'bg-cyan-400 w-6' : 'bg-white/35 w-2 hover:bg-white/70'"
                                              class="h-2 rounded-full transition-all duration-300 block"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- Progress bar -->
                        <div class="absolute bottom-0 left-0 right-0 h-[3px] bg-white/10 z-20">
                            <div class="h-full bg-gradient-to-r from-cyan-400 to-emerald-400 transition-[width] duration-75 ease-linear"
                                 :style="'width: ' + progress + '%'"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GUIDE DE PRÉLÈVEMENT INTERACTIF -->
    <section id="prelevement" class="scroll-mt-24 py-16 lg:py-20 bg-[#030914] border-t border-white/10">
        <div data-reveal class="max-w-5xl mx-auto px-5 sm:px-8"
             x-data="{
                tab: 'plumes',
                guides: {
                    plumes: {
                        title: 'Plumes fraîchement prélevées',
                        badge: 'Méthode recommandée',
                        stability: 'Conservation à température ambiante · Enveloppe sèche',
                        summary: 'Prélevez 3 à 4 petites plumes pectorales ou ventrales avec leur bulbe (calamus) intact.',
                        tips: [
                            'Ne coupez jamais la plume aux ciseaux : l’ADN se trouve dans la racine (bulbe).',
                            'Évitez de toucher la base du tuyau avec les doigts pour ne pas contaminer l’échantillon.',
                            'Glissez les plumes dans un sachet zip propre et sec, étiqueté avec l’ID de l’oiseau.'
                        ]
                    },
                    sang: {
                        title: 'Goutte de sang sur buvard',
                        badge: 'Idéal multi-analyses',
                        stability: 'Séchage 10 min à l’air libre · Carte FTA ou papier buvard',
                        summary: 'Déposez 1 à 2 gouttes de sang propres sur papier buvard stérile ou carte FTA.',
                        tips: [
                            'Laissez sécher à l’air libre pendant 10 minutes à l’abri de la poussière.',
                            'Utilisez un buvard distinct par oiseau afin d’éviter toute contamination croisée.',
                            'Recommandé lorsque vous demandez simultanément sexage + dépistage de pathogènes.'
                        ]
                    },
                    coquille: {
                        title: 'Coquille après éclosion',
                        badge: 'Non invasif dès J0',
                        stability: 'Tube ou sachet individuel sec · Membrane interne incluse',
                        summary: 'Récupérez un fragment de coquille contenant la membrane interne juste après la sortie du poussin.',
                        tips: [
                            'Veillez à ce que la membrane soit bien présente à l’intérieur de la coquille.',
                            'Laissez sécher naturellement avant de placer le fragment dans un tube ou sachet individuel.',
                            'Ne mélangez pas les coquilles d’une même couvée dans un seul contenant.'
                        ]
                    }
                }
             }">
            <div class="rounded-3xl bg-[#0A1628] border border-white/10 p-6 sm:p-10 shadow-2xl">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8">
                    <div>
                        <p class="text-emerald-400 text-xs font-bold uppercase tracking-[0.2em] mb-2">Bonnes pratiques</p>
                        <h2 class="font-outfit font-extrabold text-2xl sm:text-3xl text-white">Comment préparer votre prélèvement ?</h2>
                    </div>
                    <div class="inline-flex p-1.5 rounded-2xl bg-[#030914] border border-white/10 self-start">
                        <button type="button" @click="tab = 'plumes'"
                                :class="tab === 'plumes' ? 'bg-cyan-500 text-[#030914] font-bold shadow-md shadow-cyan-500/20' : 'text-slate-300 hover:text-white'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all duration-200">Plumes</button>
                        <button type="button" @click="tab = 'sang'"
                                :class="tab === 'sang' ? 'bg-cyan-500 text-[#030914] font-bold shadow-md shadow-cyan-500/20' : 'text-slate-300 hover:text-white'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all duration-200">Sang</button>
                        <button type="button" @click="tab = 'coquille'"
                                :class="tab === 'coquille' ? 'bg-cyan-500 text-[#030914] font-bold shadow-md shadow-cyan-500/20' : 'text-slate-300 hover:text-white'"
                                class="px-4 py-2 rounded-xl text-xs sm:text-sm transition-all duration-200">Coquille</button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">
                    <div class="md:col-span-5">
                        <span class="inline-block px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-300 text-xs font-semibold mb-3"
                              x-text="guides[tab].badge"></span>
                        <h3 class="font-outfit font-bold text-xl text-white mb-2" x-text="guides[tab].title"></h3>
                        <p class="text-slate-300 text-sm leading-relaxed mb-4" x-text="guides[tab].summary"></p>
                        <div class="px-3.5 py-2.5 rounded-xl bg-[#030914]/70 border border-white/10 text-xs text-cyan-300 font-medium"
                             x-text="guides[tab].stability"></div>
                    </div>
                    <ul class="md:col-span-7 space-y-3">
                        <template x-for="(tip, i) in guides[tab].tips" :key="tab + '-' + i">
                            <li class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#030914]/75 border border-white/5 text-sm text-slate-300 transition hover:border-cyan-400/25">
                                <span class="w-6 h-6 rounded-full bg-cyan-500/15 text-cyan-300 font-mono text-xs flex items-center justify-center shrink-0 mt-0.5"
                                      x-text="i + 1"></span>
                                <span x-text="tip"></span>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ESPÈCES SUPPORTÉES + FILTRE INSTANTANÉ -->
    <section id="species" class="scroll-mt-24 py-20 lg:py-24 bg-[#071224] border-t border-white/10">
        @php
            $families = [
                ['code' => 'PS-01', 'name' => 'Psittacidés', 'desc' => 'Aras, Gris du Gabon, Cacatoès, Amazones, Youyous', 'count' => '350+ espèces', 'primer' => 'AMORCE-PSITT'],
                ['code' => 'AG-02', 'name' => 'Agapornidés', 'desc' => 'Inséparables Roseicollis, Personatus, Fischeri', 'count' => '9 espèces', 'primer' => 'AMORCE-AGAP'],
                ['code' => 'CL-03', 'name' => 'Columbidés', 'desc' => 'Pigeons voyageurs, tourterelles, colombes', 'count' => '310+ espèces', 'primer' => 'AMORCE-COLUMB'],
                ['code' => 'ES-04', 'name' => 'Estrildidés', 'desc' => 'Diamants mandarins, Goulds, Paddas, Moineaux', 'count' => '144+ espèces', 'primer' => 'AMORCE-ESTRIL'],
                ['code' => 'FA-05', 'name' => 'Falconidés', 'desc' => 'Faucons pèlerins, laniers, buses, éperviers', 'count' => '62+ espèces', 'primer' => 'AMORCE-FALCON'],
                ['code' => 'GL-06', 'name' => 'Galliformes', 'desc' => 'Faisans, cailles, paons, perdrix et volailles', 'count' => '295+ espèces', 'primer' => 'AMORCE-GALLI'],
            ];
        @endphp
        <div class="max-w-7xl mx-auto px-5 sm:px-8"
             x-data="{
                query: '',
                families: @js($families),
                get filtered() {
                    const q = this.query.trim().toLowerCase();
                    if (!q) return this.families;
                    return this.families.filter(f =>
                        (f.name + ' ' + f.desc + ' ' + f.code + ' ' + f.primer).toLowerCase().includes(q)
                    );
                }
             }">
            <div data-reveal class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl">
                    <p class="text-cyan-400 text-xs font-bold uppercase tracking-[0.2em] mb-3">Base génétique</p>
                    <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight">Espèces supportées</h2>
                    <p class="text-slate-400 text-base sm:text-lg mt-3 leading-relaxed">
                        Couverture moléculaire sur plus de 1 200 espèces avec jeux d'amorces adaptés par famille phylogénétique.
                    </p>
                </div>

                <!-- Search input + live result badge -->
                <div class="w-full md:w-80 space-y-2">
                    <div class="flex items-center justify-between text-xs">
                        <label for="species-filter" class="text-slate-400 font-medium">Filtrer par espèce ou amorce</label>
                        <span aria-live="polite" class="font-mono text-cyan-300 tabular-nums"
                              x-text="filtered.length + (filtered.length > 1 ? ' familles' : ' famille')"></span>
                    </div>
                    <div class="relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2 pointer-events-none" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input id="species-filter"
                               type="search"
                               x-model="query"
                               placeholder="Ex : Ara, Gris, Faucon, Pigeon..."
                               class="w-full bg-[#030914] border border-white/15 focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/50 rounded-2xl pl-11 pr-4 py-3 text-sm text-white placeholder-slate-500 transition">
                    </div>
                </div>
            </div>

            <div data-reveal class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="family in filtered" :key="family.code">
                    <div class="service-card rounded-3xl bg-[#0A1628] border border-white/10 hover:border-cyan-400/40 p-7">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div>
                                <span class="font-mono text-xs text-cyan-300 font-semibold" x-text="family.code"></span>
                                <h3 class="font-outfit font-bold text-2xl text-white mt-1" x-text="family.name"></h3>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-400/20 text-emerald-300 text-xs font-semibold whitespace-nowrap"
                                  x-text="family.count"></span>
                        </div>
                        <p class="text-slate-300 text-sm leading-relaxed mb-4" x-text="family.desc"></p>
                        <div class="pt-3 border-t border-white/5 flex items-center justify-between text-xs text-slate-400">
                            <span>Jeu d'amorces</span>
                            <span class="font-mono text-slate-300" x-text="family.primer"></span>
                        </div>
                    </div>
                </template>
            </div>

            <div x-show="filtered.length === 0" x-cloak
                 class="text-center py-12 px-6 rounded-3xl bg-[#0A1628] border border-white/10 mt-6">
                <p class="text-slate-300 text-sm mb-4">Aucune famille correspondante trouvée pour « <span class="text-white font-semibold" x-text="query"></span> ».</p>
                <button type="button" @click="query = ''" class="text-xs font-semibold text-cyan-300 hover:text-cyan-200 underline">Réinitialiser le filtre</button>
            </div>

            <div data-reveal class="mt-14 text-center">
                <a href="{{ auth()->check() ? route('client.submit') : route('register') }}"
                   class="nav-cta-shine btn-3d-primary group inline-flex items-center gap-2.5 bg-gradient-to-r from-emerald-400 to-cyan-400 hover:from-emerald-300 hover:to-cyan-300 text-[#030914] font-extrabold text-sm py-4 px-8 rounded-2xl">
                    Soumettre une espèce non référencée
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="scroll-mt-24 py-20 bg-[#030914] border-t border-white/10">
        @php
            $faqs = [
                [
                    'q' => 'À partir de quel âge peut-on sexer un oiseau par ADN ?',
                    'a' => 'Dès l’éclosion (à partir de la membrane de coquille) ou dès que les premières plumes pectorales peuvent être prélevées avec leur bulbe intact. L’ADN ne change pas avec l’âge.'
                ],
                [
                    'q' => "Pourquoi privilégier le prélèvement de plumes plutôt qu'une prise de sang ?",
                    'a' => "Le prélèvement de plumes constitue une méthode moins invasive, qui limite la manipulation de l'oiseau et réduit ainsi son stress. Contrairement au prélèvement sanguin, il évite la ponction d'un vaisseau sanguin et les risques associés, notamment les saignements et les complications pouvant être graves chez les petits oiseaux. Une prise de sang mal réalisée ou excessive peut, dans certains cas, mettre en danger la vie de l'animal.\n\nLe prélèvement de plumes, lorsqu'il est correctement effectué, permet donc d'obtenir de l'ADN tout en privilégiant le confort et la sécurité de l'oiseau."
                ],
                [
                    'q' => 'Quelle est la différence de fiabilité entre plume, sang et coquille ?',
                    'a' => 'Les trois supports offrent la même précision analytique (99,9%) dès lors que le prélèvement contient suffisamment de cellules nucléées (bulbe présent sur la plume, membrane présente dans la coquille, ou goutte de sang propre).'
                ],
                [
                    'q' => 'Comment vérifier l’authenticité d’un certificat GenDer Lab ?',
                    'a' => 'Chaque rapport PDF généré comporte un QR code unique lié à votre échantillon. En le scannant, n’importe quel acheteur ou vétérinaire accède en ligne à la page de validation officielle.'
                ],
                [
                    'q' => 'Sous quel délai les résultats sont-ils disponibles ?',
                    'a' => 'Une fois l’échantillon réceptionné au laboratoire, le délai moyen de rendu est de 24 à 72 heures ouvrées, avec notification directe dans votre tableau de bord.'
                ],
            ];
        @endphp
        <div data-reveal class="max-w-4xl mx-auto px-5 sm:px-8" x-data="{ openIndex: 0 }">
            <div class="text-center mb-12">
                <p class="text-cyan-400 text-xs font-bold uppercase tracking-[0.2em] mb-3">Questions fréquentes</p>
                <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl text-white">Ce que demandent nos éleveurs</h2>
            </div>

            <div class="space-y-3">
                @foreach($faqs as $idx => $faq)
                    <div class="rounded-2xl bg-[#0A1628] border border-white/10 overflow-hidden transition-colors duration-200"
                         :class="openIndex === {{ $idx }} ? 'border-cyan-400/35' : ''">
                        <button type="button"
                                @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                                :aria-expanded="(openIndex === {{ $idx }}).toString()"
                                class="w-full px-6 py-5 text-left flex items-center justify-between gap-4 hover:bg-white/[0.02] transition">
                            <span class="font-outfit font-semibold text-base sm:text-lg text-white">{{ $faq['q'] }}</span>
                            <svg class="w-5 h-5 text-cyan-400 shrink-0 transition-transform duration-300"
                                 :class="openIndex === {{ $idx }} ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="faq-panel" :class="openIndex === {{ $idx }} ? 'is-open' : ''">
                            <div>
                                <div class="px-6 pb-5 text-sm text-slate-300 leading-relaxed border-t border-white/5 pt-4 whitespace-pre-line">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FINAL CTA -->
    <section class="py-20 bg-gradient-to-br from-[#081A33] via-[#061224] to-[#041821] border-t border-white/10 relative overflow-hidden">
        <div class="pointer-events-none absolute -top-20 left-1/3 w-96 h-96 rounded-full bg-cyan-500/10 blur-[120px] orb-drift"></div>
        <div data-reveal class="max-w-4xl mx-auto px-5 sm:px-8 text-center relative z-10">
            <h2 class="font-outfit font-extrabold text-3xl sm:text-4xl lg:text-5xl text-white tracking-tight mb-5">
                Prêt à lancer votre première analyse ?
            </h2>
            <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto mb-9 leading-relaxed">
                Créez votre compte éleveur ou vétérinaire en quelques instants, enregistrez vos oiseaux et suivez vos analyses jusqu'au certificat PDF.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ auth()->check() ? route('client.submit') : route('register') }}"
                   class="nav-cta-shine btn-3d-primary group inline-flex items-center gap-2.5 bg-gradient-to-r from-cyan-400 to-emerald-400 hover:from-cyan-300 hover:to-emerald-300 text-[#030914] font-extrabold text-sm sm:text-base py-4 px-8 rounded-2xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 focus-visible:ring-offset-2 focus-visible:ring-offset-[#061224]">
                    Demander une analyse
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" width="16" height="16" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                <a href="#prelevement"
                   class="btn-3d-glass inline-flex items-center gap-2 surface-glass text-white font-semibold text-sm sm:text-base py-4 px-8 rounded-2xl">
                    Voir les consignes de prélèvement
                </a>
            </div>
        </div>
    </section>
    </main>

    <!-- FOOTER -->
    <footer id="contact" class="scroll-mt-24 bg-[#020710] text-slate-300 py-14 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-5 sm:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-10">
                <div class="md:col-span-2">
                    <img src="{{ asset('images/logo.png') }}" alt="GenDer Lab" loading="lazy" decoding="async" class="h-16 sm:h-20 w-auto mb-5 object-contain">
                    <p class="text-slate-400 text-sm leading-relaxed max-w-md">
                        Plateforme de sexage ADN et de détection de pathogènes pour oiseaux de compagnie, psittacidés, rapaces et volailles. Rapports certifiés et données sécurisées.
                    </p>
                </div>

                <div>
                    <h4 class="font-outfit font-bold text-white mb-4 text-sm uppercase tracking-wider">Navigation</h4>
                    <ul class="space-y-2.5 text-slate-400 text-sm">
                        <li><a href="#services" class="hover:text-cyan-300 transition">Sexage ADN &amp; Services</a></li>
                        <li><a href="#how" class="hover:text-cyan-300 transition">Processus en 4 étapes</a></li>
                        <li><a href="#prelevement" class="hover:text-cyan-300 transition">Guide de prélèvement</a></li>
                        <li><a href="#species" class="hover:text-cyan-300 transition">Espèces couvertes</a></li>
                        <li><a href="#faq" class="hover:text-cyan-300 transition">Questions fréquentes</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-outfit font-bold text-white mb-4 text-sm uppercase tracking-wider">Contact</h4>
                    <ul class="space-y-3.5 text-slate-400 text-sm">
                        <li class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-cyan-300 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            Algérie
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-cyan-300 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <a href="tel:0669084702" class="hover:text-white transition font-medium">0669 08 47 02</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-cyan-300 shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            </span>
                            <a href="mailto:info.genderlab.dz@gmail.com" class="hover:text-white transition font-medium break-all">info.genderlab.dz@gmail.com</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center text-pink-400 shrink-0">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm3.98-10.822a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </span>
                            <a href="https://instagram.com/genderlab_dz" target="_blank" rel="noopener noreferrer" class="hover:text-pink-300 transition font-medium">@genderlab_dz</a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-white/10 pt-7 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-slate-500">
                <p>© {{ date('Y') }} GenDer Lab — Tous droits réservés.</p>
                <div class="flex flex-wrap gap-5">
                    <button type="button" @click="openLegal('mentions', $el)" class="hover:text-slate-200 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded cursor-pointer">Mentions légales</button>
                    <button type="button" @click="openLegal('privacy', $el)" class="hover:text-slate-200 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded cursor-pointer">Politique de confidentialité</button>
                    <button type="button" @click="openLegal('cgu', $el)" class="hover:text-slate-200 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 rounded cursor-pointer">CGU</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- LEGAL MODAL -->
    <div x-show="legalModal !== null" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="dialog" aria-modal="true" aria-labelledby="legal-modal-title"
         @keydown.escape.window="if (legalModal !== null) closeLegal()"
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
        <div @click.outside="closeLegal()"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
             class="w-full max-w-lg rounded-3xl bg-[#0A1628] border border-white/15 p-6 sm:p-8 shadow-2xl">
            <div class="flex items-start justify-between gap-4 mb-4">
                <h3 id="legal-modal-title" class="font-outfit font-bold text-xl text-white">
                    <span x-show="legalModal === 'mentions'">Mentions légales</span>
                    <span x-show="legalModal === 'privacy'">Politique de confidentialité</span>
                    <span x-show="legalModal === 'cgu'">Conditions Générales d'Utilisation</span>
                </h3>
                <button type="button" x-ref="modalClose" @click="closeLegal()" aria-label="Fermer"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10 transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                    <svg class="w-5 h-5" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="text-sm text-slate-300 leading-relaxed space-y-3">
                <template x-if="legalModal === 'mentions'">
                    <div class="space-y-2">
                        <p><strong>GenDer Lab</strong> — Laboratoire de sexage moléculaire et de diagnostic génétique aviaire (Algérie).</p>
                        <p>Contact : <a href="mailto:info.genderlab.dz@gmail.com" class="text-cyan-300 underline">info.genderlab.dz@gmail.com</a> · Téléphone : 0669 08 47 02.</p>
                    </div>
                </template>
                <template x-if="legalModal === 'privacy'">
                    <div class="space-y-2">
                        <p>Les informations liées à votre compte et aux échantillons déclarés (espèce, numéro de bague, photos de prélèvement) sont utilisées uniquement pour le traitement biologique et l'émission des certificats.</p>
                        <p>Les pages de vérification QR affichent uniquement les données nécessaires à l'authentification du rapport.</p>
                    </div>
                </template>
                <template x-if="legalModal === 'cgu'">
                    <div class="space-y-2">
                        <p>La fiabilité de l'analyse repose sur la qualité et la traçabilité du prélèvement transmis par le client.</p>
                        <p>En cas de prélèvement non conforme ou contaminé, le laboratoire peut demander un nouvel envoi avant validation du résultat.</p>
                    </div>
                </template>
            </div>
            <div class="mt-6 text-right">
                <button type="button" @click="closeLegal()"
                        class="px-5 py-2 rounded-xl bg-cyan-400 hover:bg-cyan-300 text-[#030914] font-bold text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-400 cursor-pointer">
                    Fermer
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const items = document.querySelectorAll('[data-reveal]');
            if (!('IntersectionObserver' in window)) {
                items.forEach(el => el.classList.add('is-visible'));
                return;
            }
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

            items.forEach(el => observer.observe(el));

            // Scroll-spy for navbar active section highlight
            const sectionIds = ['services', 'how', 'prelevement', 'species', 'faq', 'contact'];
            const sections = sectionIds.map(id => document.getElementById(id)).filter(Boolean);
            const syncActiveSection = () => {
                const offset = window.scrollY + 140;
                let current = sectionIds[0];
                for (const sec of sections) {
                    if (sec.offsetTop <= offset) current = sec.id;
                }
                if (window.Alpine && document.body._x_dataStack) {
                    document.body._x_dataStack[0].activeSection = current;
                }
            };
            window.addEventListener('scroll', syncActiveSection, { passive: true });
            syncActiveSection();

            // Interactive 3D perspective mouse-tilt & spotlight for desktop pointer devices
            const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;
            if (!reduced && finePointer) {
                document.querySelectorAll('[data-tilt]').forEach(card => {
                    const maxTilt = parseFloat(card.dataset.tilt || '5');
                    card.addEventListener('mouseenter', () => card.classList.add('is-tilting'));
                    card.addEventListener('mousemove', (e) => {
                        const rect = card.getBoundingClientRect();
                        const px = (e.clientX - rect.left) / rect.width;
                        const py = (e.clientY - rect.top) / rect.height;
                        const rx = ((0.5 - py) * 2 * maxTilt).toFixed(2);
                        const ry = ((px - 0.5) * 2 * maxTilt).toFixed(2);
                        card.style.setProperty('--rx', rx + 'deg');
                        card.style.setProperty('--ry', ry + 'deg');
                        card.style.setProperty('--mx', (px * 100).toFixed(1) + '%');
                        card.style.setProperty('--my', (py * 100).toFixed(1) + '%');
                    });
                    card.addEventListener('mouseleave', () => {
                        card.classList.remove('is-tilting');
                        card.style.setProperty('--rx', '0deg');
                        card.style.setProperty('--ry', '0deg');
                    });
                });
            }
        });
    </script>
</body>
</html>

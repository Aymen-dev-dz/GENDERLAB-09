@php
    $user = Auth::user();
    $role = $user->role ?? 'client';

    $roleMeta = match ($role) {
        'admin' => [
            'label' => 'Administration',
            'short' => 'Admin',
            'badge' => 'bg-violet-50 text-violet-700 border-violet-200/80',
            'dot' => 'bg-violet-500',
            'avatar' => 'bg-gradient-to-br from-violet-600 to-indigo-600 text-white shadow-violet-500/25',
            'active' => 'bg-violet-50 text-violet-700 border-violet-200/90 shadow-sm',
            'mobileActive' => 'bg-violet-50 text-violet-700 border-violet-200',
        ],
        'biologist' => [
            'label' => 'Espace Biologiste',
            'short' => 'Biologiste',
            'badge' => 'bg-cyan-50 text-cyan-700 border-cyan-200/80',
            'dot' => 'bg-cyan-500',
            'avatar' => 'bg-gradient-to-br from-cyan-500 to-blue-600 text-white shadow-cyan-500/25',
            'active' => 'bg-cyan-50 text-cyan-800 border-cyan-200/90 shadow-sm',
            'mobileActive' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
        ],
        default => [
            'label' => 'Espace Client',
            'short' => 'Client',
            'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dot' => 'bg-emerald-500',
            'avatar' => 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-emerald-500/25',
            'active' => 'bg-emerald-50 text-emerald-800 border-emerald-200/90 shadow-sm',
            'mobileActive' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        ],
    };

    $isDashboardActive = request()->routeIs('dashboard') || ($role === 'client' && request()->routeIs('client.sample.*'));
    $isLabActive = request()->routeIs('lab.samples', 'lab.sample.*');
@endphp

<nav x-data="{ open: false }" class="sticky top-0 z-50 bg-white/95 backdrop-blur-xl border-b border-slate-200/80 shadow-[0_4px_24px_-4px_rgba(2,16,37,0.06)]">
    <!-- Top Brand Accent Line -->
    <div class="h-[3px] w-full bg-gradient-to-r from-[#4de12f] via-[#0084ff] to-[#22d3ee]"></div>

    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-[70px]">
            <!-- Left: Logo + Role Pill + Links -->
            <div class="flex items-center gap-4 lg:gap-6">
                <div class="shrink-0 flex items-center gap-3">
                    <a href="{{ route('dashboard') }}" class="flex items-center group focus:outline-none">
                        <img src="{{ asset('images/logo.png') }}" alt="GenDer Lab" class="h-11 sm:h-12 w-auto transition-transform duration-200 group-hover:scale-[1.03]">
                    </a>

                    <span class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider border {{ $roleMeta['badge'] }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $roleMeta['dot'] }}"></span>
                        {{ $roleMeta['label'] }}
                    </span>
                </div>

                <!-- Desktop Navigation Links -->
                <div class="hidden md:flex items-center gap-1.5">
                    <a href="{{ route('dashboard') }}"
                       class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ $isDashboardActive ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>Tableau de bord</span>
                    </a>

                    @if($role === 'admin')
                        <a href="{{ route('admin.index') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ request()->routeIs('admin.*') ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                            </svg>
                            <span>Administration</span>
                        </a>

                        <a href="{{ route('lab.samples') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ $isLabActive ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>Laboratoire</span>
                        </a>

                        <a href="{{ route('lab.scan') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ request()->routeIs('lab.scan') ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>Scanner QR</span>
                        </a>
                    @elseif($role === 'biologist')
                        <a href="{{ route('lab.samples') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ $isLabActive ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                            </svg>
                            <span>Laboratoire</span>
                        </a>

                        <a href="{{ route('lab.scan') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ request()->routeIs('lab.scan') ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                            <span>Scanner QR</span>
                        </a>
                    @elseif($role === 'client')
                        <a href="{{ route('client.submit') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ request()->routeIs('client.submit') ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Nouveau Test</span>
                        </a>

                        <a href="{{ route('client.instructions') }}"
                           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold uppercase tracking-wider border transition-all duration-150 {{ request()->routeIs('client.instructions') ? $roleMeta['active'] : 'border-transparent text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span>Guide</span>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right: Settings Dropdown -->
            <div class="hidden md:flex md:items-center md:gap-3">
                <x-dropdown align="right" width="56">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-3 px-2.5 py-1.5 pr-3.5 border border-slate-200/80 rounded-2xl bg-slate-50/80 hover:bg-white hover:border-slate-300 text-slate-700 transition-all duration-150 shadow-sm focus:outline-none">
                            <div class="w-8 h-8 rounded-xl flex items-center justify-center font-black text-xs uppercase shadow-sm {{ $roleMeta['avatar'] }}">
                                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                            </div>
                            <div class="text-left leading-tight">
                                <div class="text-xs font-bold text-slate-800 max-w-[140px] truncate">{{ $user->name }}</div>
                                <div class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">{{ $roleMeta['short'] }}</div>
                            </div>
                            <svg class="w-4 h-4 text-slate-400 transition-transform duration-150" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="px-4 py-3 border-b border-slate-100 bg-slate-50/70">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-xs font-bold text-slate-800 truncate">{{ $user->name }}</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $roleMeta['badge'] }}">
                                    {{ $roleMeta['short'] }}
                                </span>
                            </div>
                            <div class="text-[11px] text-slate-500 truncate mt-0.5">{{ $user->email }}</div>
                        </div>

                        <div class="py-1">
                            <x-dropdown-link :href="route('profile.edit')" class="flex items-center gap-2.5 text-slate-700 font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                <span>{{ __('Mon Profil') }}</span>
                            </x-dropdown-link>

                            <x-dropdown-link :href="route('verify.index')" class="flex items-center gap-2.5 text-slate-700 font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                <span>Vérifier un certificat</span>
                            </x-dropdown-link>

                            <x-dropdown-link :href="url('/')" class="flex items-center gap-2.5 text-slate-700 font-medium">
                                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
                                </svg>
                                <span>Accueil du site</span>
                            </x-dropdown-link>
                        </div>

                        <div class="border-t border-slate-100 py-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault(); this.closest('form').submit();"
                                        class="flex items-center gap-2.5 text-rose-600 hover:bg-rose-50 font-bold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span>{{ __('Déconnexion') }}</span>
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (Mobile) -->
            <div class="flex items-center gap-2 md:hidden">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider border {{ $roleMeta['badge'] }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $roleMeta['dot'] }}"></span>
                    {{ $roleMeta['short'] }}
                </span>

                <button @click="open = ! open"
                        aria-label="Menu de navigation"
                        class="inline-flex items-center justify-center p-2.5 rounded-xl text-slate-500 hover:text-slate-900 hover:bg-slate-100 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-t border-slate-100 shadow-lg">
        <!-- User Info Header -->
        <div class="px-4 py-3.5 bg-slate-50/80 border-b border-slate-100 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-sm uppercase shadow-sm {{ $roleMeta['avatar'] }}">
                {{ strtoupper(mb_substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0 flex-1">
                <div class="font-bold text-sm text-slate-900 truncate">{{ $user->name }}</div>
                <div class="text-xs text-slate-500 truncate">{{ $user->email }}</div>
            </div>
        </div>

        <!-- Role Navigation Links -->
        <div class="py-3 px-3 space-y-1">
            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ $isDashboardActive ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span>Tableau de bord</span>
            </a>

            @if($role === 'admin')
                <a href="{{ route('admin.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ request()->routeIs('admin.*') ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                    <span>Administration</span>
                </a>

                <a href="{{ route('lab.samples') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ $isLabActive ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    <span>Laboratoire</span>
                </a>

                <a href="{{ route('lab.scan') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ request()->routeIs('lab.scan') ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    <span>Scanner QR</span>
                </a>
            @elseif($role === 'biologist')
                <a href="{{ route('lab.samples') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ $isLabActive ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                    <span>Laboratoire</span>
                </a>

                <a href="{{ route('lab.scan') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ request()->routeIs('lab.scan') ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                    </svg>
                    <span>Scanner QR</span>
                </a>
            @elseif($role === 'client')
                <a href="{{ route('client.submit') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ request()->routeIs('client.submit') ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Nouveau Test</span>
                </a>

                <a href="{{ route('client.instructions') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold border transition {{ request()->routeIs('client.instructions') ? $roleMeta['mobileActive'] : 'border-transparent text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    <span>Guide du prélèvement</span>
                </a>
            @endif
        </div>

        <!-- Secondary & Account Links -->
        <div class="pt-2 pb-4 px-3 border-t border-slate-100 space-y-1">
            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span>{{ __('Mon Profil') }}</span>
            </a>

            <a href="{{ route('verify.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <span>Vérifier un certificat</span>
            </a>

            <a href="{{ url('/') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-slate-900 transition">
                <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9" />
                </svg>
                <span>Accueil du site</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-bold text-rose-600 hover:bg-rose-50 transition text-left">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>{{ __('Déconnexion') }}</span>
                </button>
            </form>
        </div>
    </div>
</nav>

<nav x-data="{ open: false }" class="bg-white/95 border-b border-blue-50 sticky top-0 z-50 backdrop-blur-md shadow-[0_4px_30px_rgba(37,99,235,0.06)] relative">
    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-cyan-400 via-blue-500 to-indigo-600"></div>
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="flex justify-between h-20">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-16 md:h-20 w-auto">
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                        {{ __('Tableau de bord') }}
                    </x-nav-link>

                    @if(Auth::user()->role === 'admin')
                        <x-nav-link :href="route('admin.index')" :active="request()->routeIs('admin.index')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                            Admin
                        </x-nav-link>
                        <x-nav-link :href="route('lab.samples')" :active="request()->routeIs('lab.samples')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                            Laboratoire
                        </x-nav-link>
                    @elseif(Auth::user()->role === 'biologist')
                        <x-nav-link :href="route('lab.samples')" :active="request()->routeIs('lab.samples')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                            Laboratoire
                        </x-nav-link>
                        <x-nav-link :href="route('lab.scan')" :active="request()->routeIs('lab.scan')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                            Scanner QR
                        </x-nav-link>
                    @elseif(Auth::user()->role === 'client')
                        <x-nav-link :href="route('client.submit')" :active="request()->routeIs('client.submit')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                            Nouveau Test
                        </x-nav-link>
                        <x-nav-link :href="route('client.instructions')" :active="request()->routeIs('client.instructions')" class="text-sm font-bold uppercase tracking-widest text-slate-500 hover:text-indigo-600 transition">
                            Guide
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-slate-100 text-sm leading-4 font-bold rounded-xl text-slate-500 bg-slate-50 hover:text-indigo-600 hover:bg-white transition ease-in-out duration-150 shadow-sm">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-black text-xs uppercase">{{ substr(Auth::user()->name, 0, 1) }}</div>
                                {{ Auth::user()->name }}
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Mon Profil') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();" class="text-rose-600 font-bold">
                                {{ __('Déconnexion') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-100">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl font-bold">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @if(Auth::user()->role === 'client')
                <x-responsive-nav-link :href="route('client.submit')" :active="request()->routeIs('client.submit')" class="rounded-xl font-bold">
                    Nouveau Test
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('client.instructions')" :active="request()->routeIs('client.instructions')" class="rounded-xl font-bold">
                    Guide du prélèvement
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-slate-100">
            <div class="px-6 flex items-center gap-4 py-4 bg-slate-50">
                <div class="w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center text-white font-black text-lg">{{ substr(Auth::user()->name, 0, 1) }}</div>
                <div>
                    <div class="font-bold text-base text-slate-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-slate-500">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-3 space-y-1 px-4 mb-6">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl font-bold">
                    {{ __('Profil') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();" class="rounded-xl font-bold text-rose-600">
                        {{ __('Déconnexion') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

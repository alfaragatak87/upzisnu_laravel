<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/90 shadow-sm backdrop-blur">
    @php($isAdmin = auth()->check() && (bool) auth()->user()->is_admin)
    @php($isPetugas = auth()->check() && auth()->user()->isPetugasDusun())
    @php($petugasDusun = $isPetugas ? auth()->user()->gkoinDusun?->nama : null)
    <!-- Primary Navigation Menu -->
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-slate-700" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden sm:ms-10 sm:flex sm:items-center sm:gap-2">
                    @if ($isAdmin)
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            Dashboard
                        </x-nav-link>
                        <x-nav-link :href="route('admin.gkoin.dusun.index')" :active="request()->routeIs('admin.gkoin.dusun.*')">
                            Dusun
                        </x-nav-link>
                        <x-nav-link :href="route('admin.petugas.index')" :active="request()->routeIs('admin.petugas.*')">
                            Petugas
                        </x-nav-link>
                        <x-nav-link :href="route('admin.gkoin.setoran.index')" :active="request()->routeIs('admin.gkoin.setoran.*')">
                            Setoran
                        </x-nav-link>
                        <x-nav-link :href="route('admin.gkoin.rekap.index')" :active="request()->routeIs('admin.gkoin.rekap.*')">
                            Rekap
                        </x-nav-link>
                        <x-nav-link :href="route('admin.backup.index')" :active="request()->routeIs('admin.backup.*')">
                            Backup
                        </x-nav-link>
                    @elseif ($isPetugas)
                        <x-nav-link :href="route('petugas.setoran.index')" :active="request()->routeIs('petugas.*')">
                            Setoran Dusun
                        </x-nav-link>
                    @else
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:ms-6 sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-md border border-slate-200 bg-white px-3 py-2 text-sm font-medium leading-4 text-slate-600 hover:border-slate-300 hover:text-slate-800 focus:outline-none transition ease-in-out duration-150">
                            <div class="max-w-[180px] truncate">{{ Auth::user()->name }}</div>
                            @if ($isAdmin)
                                <span class="ms-2 inline-flex items-center rounded-md bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-700">
                                    Admin
                                </span>
                            @elseif ($isPetugas)
                                <span class="ms-2 inline-flex items-center rounded-md bg-indigo-100 px-2 py-0.5 text-xs font-semibold text-indigo-700">
                                    Petugas
                                </span>
                            @endif

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden border-t border-slate-200 bg-white/95 sm:hidden">
        <div class="space-y-1 px-4 pb-3 pt-2">
            @if ($isAdmin)
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    Dashboard
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.gkoin.dusun.index')" :active="request()->routeIs('admin.gkoin.dusun.*')">
                    Dusun
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.petugas.index')" :active="request()->routeIs('admin.petugas.*')">
                    Petugas
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.gkoin.setoran.index')" :active="request()->routeIs('admin.gkoin.setoran.*')">
                    Setoran
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.gkoin.rekap.index')" :active="request()->routeIs('admin.gkoin.rekap.*')">
                    Rekap
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.backup.index')" :active="request()->routeIs('admin.backup.*')">
                    Backup
                </x-responsive-nav-link>
            @elseif ($isPetugas)
                <x-responsive-nav-link :href="route('petugas.setoran.index')" :active="request()->routeIs('petugas.*')">
                    Setoran Dusun
                </x-responsive-nav-link>
            @else
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    Dashboard
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="border-t border-slate-200 pb-3 pt-4">
            <div class="px-4">
                <div class="text-base font-medium text-slate-800">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-slate-500">{{ Auth::user()->email }}</div>
                @if ($isPetugas && $petugasDusun)
                    <div class="mt-1 text-xs font-medium text-indigo-600">Dusun: {{ $petugasDusun }}</div>
                @endif
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

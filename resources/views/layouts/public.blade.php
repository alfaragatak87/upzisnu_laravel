<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'UPZISNU Pandanwangi 01')</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-slate-50 text-slate-900 antialiased">
        @php
            $mainNav = [
                ['label' => 'Beranda', 'route' => 'public.home'],
                ['label' => 'Program', 'route' => 'public.program'],
                ['label' => 'Berita', 'route' => 'public.berita'],
                ['label' => 'Galeri', 'route' => 'public.galeri'],
                ['label' => 'Tentang', 'route' => 'public.tentang'],
                ['label' => 'Kontak', 'route' => 'public.kontak'],
            ];
            $wa = $setting->whatsapp_number ?? '6285134739466';
            $siteName = $setting->site_name_display ?? 'UPZISNU Pandanwangi 01';
            $siteTagline = $setting->site_tagline ?? 'NU CARE - LAZISNU';
        @endphp

        <div x-data="{ open: false }" class="min-h-screen">
            <header class="public-header">
                <div class="public-container py-3">
                    <div class="flex items-center justify-between gap-3">
                        <a href="{{ route('public.home') }}" class="flex items-center gap-3">
                            <img src="{{ asset('brand/logo-lazisnu.png') }}" alt="Logo LAZISNU" class="h-12 w-12 rounded-lg object-cover ring-1 ring-slate-200">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-emerald-700">{{ $siteTagline }}</p>
                                <p class="text-base font-extrabold tracking-tight text-slate-900 sm:text-lg">{{ $siteName }}</p>
                            </div>
                        </a>

                        <button @click="open = !open" type="button" class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white p-2 text-slate-700 sm:hidden">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <nav class="hidden items-center gap-1 md:flex">
                            @foreach ($mainNav as $item)
                                <a href="{{ route($item['route']) }}" class="public-nav-link {{ request()->routeIs($item['route']) ? 'active' : '' }}">{{ $item['label'] }}</a>
                            @endforeach
                            <a href="{{ route('public.gkoin') }}" class="public-nav-link {{ request()->routeIs('public.gkoin') ? 'active' : '' }}">G-KOIN</a>
                        </nav>

                        <div class="hidden items-center gap-2 md:flex">
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="public-btn-soft">WhatsApp</a>
                            <a href="{{ route('public.donasi') }}" class="public-btn-primary">Donasi</a>
                        </div>
                    </div>

                    <div x-show="open" x-transition class="mt-3 space-y-2 rounded-xl border border-slate-200 bg-white p-3 md:hidden">
                        @foreach ($mainNav as $item)
                            <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs($item['route']) ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700 hover:bg-slate-50' }}">{{ $item['label'] }}</a>
                        @endforeach
                        <a href="{{ route('public.gkoin') }}" class="block rounded-lg px-3 py-2 text-sm font-medium {{ request()->routeIs('public.gkoin') ? 'bg-emerald-50 text-emerald-800' : 'text-slate-700 hover:bg-slate-50' }}">G-KOIN</a>
                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <a href="https://wa.me/{{ $wa }}" target="_blank" class="public-btn-soft text-center">WA</a>
                            <a href="{{ route('public.donasi') }}" class="public-btn-primary text-center">Donasi</a>
                        </div>
                    </div>
                </div>
            </header>

            <main>
                @yield('content')
            </main>

            <footer class="mt-14 border-t border-slate-200 bg-white">
                <div class="public-container grid gap-6 py-8 md:grid-cols-3">
                    <div>
                        <div class="text-sm font-semibold uppercase tracking-wide text-emerald-700">{{ $siteName }}</div>
                        <p class="mt-2 text-sm text-slate-600">Pengelolaan zakat, infak, dan sedekah secara amanah, transparan, dan berdampak.</p>
                    </div>
                    <div>
                        <div class="text-sm font-semibold uppercase tracking-wide text-slate-700">Kontak</div>
                        <p class="mt-2 text-sm text-slate-600">WA: {{ $wa }}</p>
                        <p class="text-sm text-slate-600">{{ $setting->contact_address ?? 'Lumajang, Jawa Timur' }}</p>
                    </div>
                    <div>
                        <div class="text-sm font-semibold uppercase tracking-wide text-slate-700">Akses Cepat</div>
                        <div class="mt-2 flex flex-wrap gap-2">
                            <a href="{{ route('public.program') }}" class="public-chip">Program</a>
                            <a href="{{ route('public.berita') }}" class="public-chip">Berita</a>
                            <a href="{{ route('public.gkoin') }}" class="public-chip">G-KOIN</a>
                            <a href="{{ route('public.donasi') }}" class="public-chip">Donasi</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>

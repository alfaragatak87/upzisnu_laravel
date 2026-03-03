@extends('layouts.public')

@section('title', 'Beranda | '.$setting->site_name_display)

@section('content')
<section class="relative overflow-hidden bg-slate-950 text-white">
    <div class="absolute inset-0">
        <img src="{{ asset('brand/hero.jpg') }}" alt="Kegiatan UPZISNU" class="h-full w-full object-cover opacity-30">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-900/80 to-emerald-900/70"></div>
    </div>

    <div class="public-container relative grid gap-8 py-16 md:grid-cols-[1.15fr_1fr] md:items-center md:py-20">
        <div class="space-y-5">
            <div class="inline-flex rounded-full border border-emerald-300/40 bg-emerald-400/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-200">
                {{ $setting->home_badge }}
            </div>
            <h1 class="text-3xl font-extrabold leading-tight sm:text-4xl lg:text-5xl">{{ $setting->home_title }}</h1>
            <p class="max-w-2xl text-base text-slate-100 sm:text-lg">{{ $setting->home_description }}</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('public.donasi') }}" class="public-btn-primary">Donasi Sekarang</a>
                <a href="{{ route('public.gkoin') }}" class="public-btn-soft">Lihat G-KOIN</a>
                <a href="{{ route('public.kontak') }}" class="public-btn-outline">Hubungi Kami</a>
            </div>
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur">
                <div class="text-xs uppercase tracking-wide text-emerald-100">Program Aktif</div>
                <div class="mt-2 text-3xl font-bold">{{ count($programs) }}</div>
            </div>
            <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur">
                <div class="text-xs uppercase tracking-wide text-emerald-100">Berita Terkini</div>
                <div class="mt-2 text-3xl font-bold">{{ count($news) }}</div>
            </div>
            <div class="rounded-2xl border border-white/20 bg-white/10 p-4 backdrop-blur sm:col-span-2">
                <div class="text-xs uppercase tracking-wide text-emerald-100">Fokus Layanan</div>
                <div class="mt-2 text-sm font-semibold text-white">{{ $setting->home_focus }}</div>
            </div>
        </div>
    </div>
</section>

<section class="public-container py-12">
    <div class="rounded-3xl border border-emerald-100 bg-gradient-to-r from-emerald-50 via-white to-emerald-50 p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">Sosial Media Aktif</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-900">{{ $setting->home_social_title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $setting->home_social_description }}</p>
            </div>
            <a href="{{ route('public.kontak') }}" class="rounded-lg border border-emerald-200 bg-white px-4 py-2 text-sm font-semibold text-emerald-700 hover:bg-emerald-50">Detail Kontak</a>
        </div>
        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            @if ($setting->social_tiktok_url)
                <a href="{{ $setting->social_tiktok_url }}" target="_blank" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-sm">TikTok Resmi</a>
            @endif
            @if ($setting->social_facebook_url)
                <a href="{{ $setting->social_facebook_url }}" target="_blank" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-sm">Facebook Resmi</a>
            @endif
            @if ($setting->social_instagram_url)
                <a href="{{ $setting->social_instagram_url }}" target="_blank" class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-sm">Instagram Resmi</a>
            @endif
            @if (! $setting->social_tiktok_url && ! $setting->social_facebook_url && ! $setting->social_instagram_url)
                <div class="rounded-xl border border-dashed border-slate-300 bg-white px-4 py-3 text-sm text-slate-500 sm:col-span-3">Link sosial media belum diisi dari panel admin.</div>
            @endif
        </div>
    </div>
</section>

<section class="public-container pb-12">
    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="text-xl font-bold text-slate-900">Program Pilihan</h3>
                <a href="{{ route('public.program') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @foreach (array_slice($programs, 0, 3) as $program)
                    <div class="rounded-xl border border-slate-200 p-4">
                        <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $program['category'] }}</div>
                        <div class="mt-1 text-base font-bold text-slate-900">{{ $program['title'] }}</div>
                        <p class="mt-2 text-sm text-slate-600">{{ $program['description'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="mb-4 flex items-center justify-between gap-3">
                <h3 class="text-xl font-bold text-slate-900">Berita Terbaru</h3>
                <a href="{{ route('public.berita') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat Semua</a>
            </div>
            <div class="space-y-3">
                @foreach ($news as $item)
                    <div class="rounded-xl border border-slate-200 p-4">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $item['date'] }}</div>
                        <div class="mt-1 text-base font-bold text-slate-900">{{ $item['title'] }}</div>
                        <p class="mt-2 text-sm text-slate-600">{{ $item['excerpt'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.public')

@section('title', 'G-KOIN | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->badge_text }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->hero_title }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700">{{ $setting->hero_description }}</p>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_1fr]">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <img src="{{ asset('gkoin/poster.svg') }}" alt="Poster G-KOIN" class="w-full bg-slate-50 p-4">
        </div>

        <div class="space-y-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm font-semibold uppercase tracking-wide text-slate-500">Informasi</div>
                <h2 class="mt-2 text-xl font-bold text-slate-900">{{ $setting->info_title }}</h2>
                <p class="mt-2 text-sm text-slate-600">{{ $setting->info_description }}</p>
                <div class="mt-4 overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2">
                    <img src="{{ asset('gkoin/kaleng.png') }}" alt="Kaleng G-KOIN" class="h-48 w-full object-contain">
                </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="text-sm font-semibold uppercase tracking-wide text-slate-500">Akses</div>
                <div class="mt-3 grid gap-3">
                    <a href="{{ route('public.donasi') }}" class="rounded-lg bg-slate-900 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-slate-800">Dukung Program G-KOIN</a>
                    <a href="{{ route('public.kontak') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Hubungi Pengurus</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

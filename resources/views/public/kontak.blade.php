@extends('layouts.public')

@section('title', 'Kontak | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->kontak_page_badge }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->kontak_page_title }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700">{{ $setting->kontak_page_description }}</p>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="space-y-4 text-sm text-slate-700">
                <div>
                    <div class="font-semibold text-slate-900">Alamat</div>
                    <div class="mt-1">{{ $alamat }}</div>
                </div>
                <div>
                    <div class="font-semibold text-slate-900">WhatsApp</div>
                    <a href="https://wa.me/{{ $wa }}" target="_blank" class="mt-1 inline-block text-emerald-700 hover:underline">+{{ $wa }}</a>
                </div>
                <div>
                    <div class="font-semibold text-slate-900">Email</div>
                    <a href="mailto:{{ $email }}" class="mt-1 inline-block text-emerald-700 hover:underline">{{ $email }}</a>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="text-sm font-semibold text-slate-900">Akses Cepat</div>
            <div class="mt-4 grid gap-3">
                <a href="{{ route('public.donasi') }}" class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-emerald-200 hover:bg-emerald-50">Ke Halaman Donasi</a>
                <a href="{{ route('public.program') }}" class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-emerald-200 hover:bg-emerald-50">Lihat Program</a>
                <a href="{{ route('public.gkoin') }}" class="rounded-xl border border-slate-200 px-4 py-3 text-sm font-semibold text-slate-700 hover:border-emerald-200 hover:bg-emerald-50">Informasi G-KOIN</a>
            </div>
        </div>
    </div>
</section>
@endsection

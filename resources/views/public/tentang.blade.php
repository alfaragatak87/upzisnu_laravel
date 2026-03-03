@extends('layouts.public')

@section('title', 'Tentang | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-emerald-100 p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->tentang_page_badge }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->tentang_page_title }}</h1>
        <p class="mt-4 max-w-4xl text-slate-700">{{ $setting->tentang_page_description }}</p>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
            <h2 class="text-xl font-bold text-slate-900">Misi Utama</h2>
            <ul class="mt-4 list-disc space-y-3 pl-5 text-sm text-slate-700 sm:text-base">
                @foreach ($missions as $mission)
                    <li>{{ $mission }}</li>
                @endforeach
            </ul>

            <h3 class="mt-8 text-xl font-bold text-slate-900">Nilai Kerja</h3>
            <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($values as $nilai)
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm font-semibold text-slate-800">{{ $nilai }}</div>
                @endforeach
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Pengurus Inti</h2>
            <div class="mt-4 space-y-3">
                @foreach ($pengurus as $orang)
                    <div class="rounded-xl border border-slate-200 p-3">
                        <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700">{{ $orang['jabatan'] }}</div>
                        <div class="mt-1 text-sm font-bold text-slate-900">{{ $orang['nama'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection

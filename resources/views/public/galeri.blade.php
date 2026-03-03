@extends('layouts.public')

@section('title', 'Galeri | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->galeri_page_badge }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->galeri_page_title }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700">{{ $setting->galeri_page_description }}</p>
    </div>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($photos as $photo)
            <figure class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                <div class="h-56 overflow-hidden bg-slate-100">
                    <img src="{{ asset(ltrim($photo['src'], '/')) }}" alt="{{ $photo['title'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </div>
                <figcaption class="p-4">
                    <div class="text-base font-bold text-slate-900">{{ $photo['title'] }}</div>
                    <p class="mt-1 text-sm text-slate-600">{{ $photo['caption'] }}</p>
                </figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endsection

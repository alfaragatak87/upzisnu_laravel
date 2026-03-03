@extends('layouts.public')

@section('title', 'Program | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-emerald-200 bg-gradient-to-br from-emerald-50 via-white to-emerald-100 p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->program_page_badge }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->program_page_title }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700">{{ $setting->program_page_description }}</p>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2">
        @foreach ($programs as $program)
            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-1 hover:border-emerald-200 hover:shadow-lg">
                <div class="relative h-44 overflow-hidden bg-slate-100">
                    <img src="{{ asset(ltrim($program['image'], '/')) }}" alt="{{ $program['title'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </div>
                <div class="p-5">
                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-[11px] font-semibold uppercase tracking-wide text-emerald-800">{{ $program['category'] }}</span>
                    <h2 class="mt-3 text-xl font-bold text-slate-900">{{ $program['title'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $program['description'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection

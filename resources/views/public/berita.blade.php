@extends('layouts.public')

@section('title', 'Berita | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->berita_page_badge }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->berita_page_title }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700">{{ $setting->berita_page_description }}</p>
    </div>

    @if ($featured)
        <div class="mt-8 grid gap-6 lg:grid-cols-[1.1fr_1fr]">
            <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-lg">
                <div class="h-72 overflow-hidden bg-slate-100">
                    <img src="{{ asset(ltrim($featured['image'], '/')) }}" alt="{{ $featured['title'] }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                </div>
                <div class="p-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800">Featured</span>
                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">{{ $featured['date'] }}</span>
                    </div>
                    <h2 class="mt-4 text-2xl font-bold text-slate-900">{{ $featured['title'] }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $featured['excerpt'] }}</p>
                </div>
            </article>

            <div class="space-y-4">
                @forelse ($news as $item)
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Berita</span>
                            <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-800">{{ $item['date'] }}</span>
                        </div>
                        <h3 class="mt-3 text-lg font-bold text-slate-900">{{ $item['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600">{{ $item['excerpt'] }}</p>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-6 text-sm text-slate-600">Belum ada berita tambahan.</div>
                @endforelse
            </div>
        </div>
    @endif
</section>
@endsection

@extends('layouts.public')

@section('title', 'Donasi | '.$setting->site_name_display)

@section('content')
<section class="public-container py-12">
    <div class="rounded-3xl border border-slate-200 bg-white p-7 shadow-sm">
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-emerald-700">{{ $setting->donasi_page_badge }}</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900 sm:text-4xl">{{ $setting->donasi_page_title }}</h1>
        <p class="mt-3 max-w-3xl text-slate-700">{{ $setting->donasi_page_description }}</p>
    </div>

    <div class="mt-8 grid gap-6 md:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Rekening Donasi</h2>
            <div class="mt-4 space-y-1 text-slate-700">
                <div><span class="font-semibold">Bank:</span> {{ $bankName }}</div>
                <div><span class="font-semibold">No Rek:</span> {{ $accountNumber }}</div>
                <div><span class="font-semibold">A/N:</span> {{ $accountHolder }}</div>
            </div>
            <div class="mt-5 flex flex-wrap gap-2">
                <button type="button" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700" onclick="navigator.clipboard.writeText('{{ $accountNumber }}')">Salin Rekening</button>
                <a href="https://wa.me/{{ $wa }}" target="_blank" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">Konfirmasi WhatsApp</a>
            </div>
            <div class="mt-6">
                <div class="text-sm font-semibold text-slate-700">QRIS</div>
                <div class="mt-2 max-w-[260px] overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2">
                    <img src="{{ asset('brand/qris.png') }}" alt="QRIS UPZISNU" class="h-full w-full object-contain">
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Cara Donasi 3 Langkah</h2>
            <ol class="mt-4 list-decimal space-y-3 pl-5 text-slate-700">
                <li>Transfer / scan QRIS sesuai nominal donasi.</li>
                <li>Kirim konfirmasi ke WhatsApp pengurus.</li>
                <li>Dana disalurkan dan dipublikasikan secara berkala.</li>
            </ol>

            <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                Komitmen kami: amanah, transparan, dan terdokumentasi.
            </div>
        </div>
    </div>
</section>
@endsection

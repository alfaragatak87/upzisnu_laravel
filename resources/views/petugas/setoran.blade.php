<x-app-layout>
    @php
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $monthLabel = ($monthNames[$month] ?? sprintf('Bulan %02d', $month)) . ' ' . $year;
        $nominalValue = (int) old('nominal', $setoran->nominal ?? 0);
        $sudahSetor = $setoran && ((int) $setoran->nominal > 0);
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-2xl text-slate-900 leading-tight">Setor G-KOIN Dusun</h2>
                <p class="mt-1 text-base text-slate-600">{{ $dusun->nama }} • {{ $monthLabel }}</p>
            </div>
            <span class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-semibold {{ $sudahSetor ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                {{ $sudahSetor ? 'Status: Sudah Setor' : 'Status: Belum Setor' }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="admin-page space-y-4">
            @if (session('status'))
                <div class="admin-alert-ok">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="admin-alert-err">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="admin-section">
                <div class="admin-section-body">
                    <form method="GET" action="{{ route('petugas.setoran.index') }}" class="flex flex-wrap items-end gap-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Bulan</label>
                            <input type="number" min="1" max="12" name="month" value="{{ $month }}" class="w-24 rounded-lg border-slate-300 text-lg shadow-sm">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tahun</label>
                            <input type="number" min="2020" max="2100" name="year" value="{{ $year }}" class="w-28 rounded-lg border-slate-300 text-lg shadow-sm">
                        </div>
                        <button type="submit" class="admin-btn-soft">Pilih Periode</button>
                    </form>
                </div>
            </div>

            <div class="admin-section">
                <div class="admin-section-body">
                    <form method="POST" action="{{ route('petugas.setoran.store') }}" class="space-y-4">
                        @csrf
                        <input type="hidden" name="bulan" value="{{ $month }}">
                        <input type="hidden" name="tahun" value="{{ $year }}">

                        <div class="rounded-xl border border-indigo-100 bg-indigo-50 p-4" data-nominal-input>
                            <label class="mb-2 block text-sm font-semibold uppercase tracking-wide text-indigo-700">Nominal Setoran (Rp)</label>
                            <input type="hidden" name="nominal" data-nominal-raw value="{{ $nominalValue }}">
                            <input type="text" data-nominal-display inputmode="numeric" autocomplete="off" value="{{ number_format($nominalValue, 0, ',', '.') }}" class="w-full rounded-xl border-indigo-200 bg-white px-4 py-4 text-3xl font-bold tracking-wide text-slate-900 shadow-sm focus:border-indigo-400 focus:ring-indigo-300" placeholder="0" required>
                            <p class="mt-2 text-sm text-indigo-700">Ketik angka saja, titik/koma terformat otomatis.</p>
                        </div>

                        <details class="rounded-xl border border-slate-200 p-4">
                            <summary class="cursor-pointer text-sm font-semibold text-slate-700">Opsi Tambahan (opsional)</summary>
                            <div class="mt-3 grid gap-3 md:grid-cols-3">
                                <div>
                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Penyetor</label>
                                    <input type="text" name="penyetor" value="{{ old('penyetor', $setoran->penyetor ?? auth()->user()->name) }}" class="w-full rounded-lg border-slate-300 shadow-sm" placeholder="Nama penyetor">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Tanggal Setor</label>
                                    <input type="date" name="tanggal_setor" value="{{ old('tanggal_setor', optional($setoran?->tanggal_setor)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="w-full rounded-lg border-slate-300 shadow-sm">
                                </div>
                                <div>
                                    <label class="mb-1 block text-xs font-semibold uppercase tracking-wide text-slate-500">Catatan</label>
                                    <input type="text" name="catatan" value="{{ old('catatan', $setoran->catatan ?? '') }}" class="w-full rounded-lg border-slate-300 shadow-sm" placeholder="Contoh: Sudah diserahkan">
                                </div>
                            </div>
                        </details>

                        <div class="flex flex-wrap gap-3">
                            <button type="submit" class="admin-btn-primary px-6 py-3 text-lg">Setor Sekarang</button>
                            <p class="self-center text-sm text-slate-500">Satu klik, data langsung masuk ke admin utama.</p>
                        </div>
                    </form>

                    <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-600">
                        <p>Setelah disimpan, data otomatis masuk ke panel admin utama untuk rekap bulanan dan tahunan.</p>
                        <p class="mt-1">Jika status masih "Belum Setor", cek kembali nominal lalu tekan tombol <span class="font-semibold">Setor Sekarang</span>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @once
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var formatter = new Intl.NumberFormat('id-ID');

                document.querySelectorAll('[data-nominal-input]').forEach(function (container) {
                    var rawInput = container.querySelector('[data-nominal-raw]');
                    var displayInput = container.querySelector('[data-nominal-display]');

                    if (!rawInput || !displayInput) return;

                    var syncFromRaw = function () {
                        var rawDigits = String(rawInput.value || '').replace(/\D/g, '');
                        if (rawDigits === '') {
                            rawInput.value = '0';
                            displayInput.value = '0';
                            return;
                        }
                        var numeric = parseInt(rawDigits, 10);
                        rawInput.value = String(numeric);
                        displayInput.value = formatter.format(numeric);
                    };

                    var syncFromDisplay = function () {
                        var digits = String(displayInput.value || '').replace(/\D/g, '');
                        if (digits === '') {
                            rawInput.value = '0';
                            displayInput.value = '';
                            return;
                        }
                        var numeric = parseInt(digits, 10);
                        rawInput.value = String(numeric);
                        displayInput.value = formatter.format(numeric);
                    };

                    syncFromRaw();
                    displayInput.addEventListener('input', syncFromDisplay);
                    displayInput.addEventListener('blur', syncFromRaw);
                });
            });
        </script>
    @endonce
</x-app-layout>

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
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                G-KOIN: Input Setoran
            </h2>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                Periode {{ $monthLabel }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="admin-page">
            <div class="admin-surface p-4">
                <div class="admin-tabs">
                    <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                    <a href="{{ route('admin.gkoin.dusun.index') }}" class="admin-tab">Dusun</a>
                    <a href="{{ route('admin.petugas.index') }}" class="admin-tab">Petugas</a>
                    <a href="{{ route('admin.gkoin.setoran.index') }}" class="admin-tab active">Setoran</a>
                    <a href="{{ route('admin.gkoin.rekap.index', ['month' => $month, 'year' => $year]) }}" class="admin-tab">Rekap</a>
                    <a href="{{ route('admin.gkoin.public.index') }}" class="admin-tab">Publik G-KOIN</a>
                    <a href="{{ route('admin.backup.index') }}" class="admin-tab">Backup</a>
                </div>
            </div>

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
                <form method="GET" action="{{ route('admin.gkoin.setoran.index') }}" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Bulan</label>
                        <input type="number" min="1" max="12" name="month" value="{{ $month }}" class="w-24 rounded-lg border-slate-300 shadow-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Tahun</label>
                        <input type="number" min="2020" max="2100" name="year" value="{{ $year }}" class="w-28 rounded-lg border-slate-300 shadow-sm">
                    </div>
                    <button type="submit" class="admin-btn-primary">Terapkan</button>
                    <div class="rounded-lg bg-slate-50 px-3 py-2 text-sm text-slate-600">
                        Total periode:
                        <span class="font-semibold text-slate-900">Rp {{ number_format($totalNominal, 0, ',', '.') }}</span>
                    </div>
                </form>
                </div>
            </div>

            <div class="space-y-4">
                @forelse ($dusuns as $dusun)
                    @php($setoran = $setoranMap->get($dusun->id))
                    <div class="admin-section">
                        <div class="admin-section-body">
                        <div class="mb-4 flex items-center justify-between gap-3">
                            <h3 class="text-base font-semibold text-slate-900">{{ $dusun->nama }}</h3>
                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ ($setoran && ($setoran->nominal > 0)) ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                {{ ($setoran && ($setoran->nominal > 0)) ? 'Sudah setor' : 'Belum setor' }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('admin.gkoin.setoran.store') }}" class="grid gap-3 md:grid-cols-6">
                            @csrf
                            <input type="hidden" name="dusun_id" value="{{ $dusun->id }}">
                            <input type="hidden" name="bulan" value="{{ $month }}">
                            <input type="hidden" name="tahun" value="{{ $year }}">
                            @php($nominalValue = (int) old('nominal', $setoran->nominal ?? 0))

                            <div data-nominal-input>
                                <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Nominal</label>
                                <input type="hidden" name="nominal" data-nominal-raw value="{{ $nominalValue }}">
                                <input
                                    type="text"
                                    data-nominal-display
                                    inputmode="numeric"
                                    autocomplete="off"
                                    value="{{ number_format($nominalValue, 0, ',', '.') }}"
                                    class="w-full rounded-lg border-slate-300 shadow-sm"
                                    placeholder="Nominal"
                                    required
                                >
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Penyetor</label>
                                <input
                                    type="text"
                                    name="penyetor"
                                    value="{{ old('penyetor', $setoran->penyetor ?? '') }}"
                                    class="w-full rounded-lg border-slate-300 shadow-sm"
                                    placeholder="Nama penyetor"
                                >
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Tanggal Setor</label>
                                <input
                                    type="date"
                                    name="tanggal_setor"
                                    value="{{ old('tanggal_setor', optional($setoran?->tanggal_setor)->format('Y-m-d')) }}"
                                    class="w-full rounded-lg border-slate-300 shadow-sm"
                                >
                            </div>
                            <div class="md:col-span-2">
                                <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Catatan</label>
                                <input
                                    type="text"
                                    name="catatan"
                                    value="{{ old('catatan', $setoran->catatan ?? '') }}"
                                    class="w-full rounded-lg border-slate-300 shadow-sm"
                                    placeholder="Catatan (opsional)"
                                >
                            </div>
                            <div class="flex items-end gap-2">
                                <button type="submit" class="admin-btn-primary">
                                    Simpan
                                </button>
                            </div>
                        </form>

                        @if ($setoran)
                            <form method="POST" action="{{ route('admin.gkoin.setoran.destroy', $setoran) }}" class="mt-3">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="month" value="{{ $month }}">
                                <input type="hidden" name="year" value="{{ $year }}">
                                <button type="submit" class="admin-btn-danger" onclick="return confirm('Hapus data setoran ini?');">
                                    Hapus Data
                                </button>
                            </form>
                        @endif
                        </div>
                    </div>
                @empty
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                        <p class="text-sm font-semibold text-amber-800">Belum ada dusun aktif</p>
                        <p class="mt-1 text-sm text-amber-700">Tambahkan data dusun dulu supaya input setoran bisa dilakukan.</p>
                        <a href="{{ route('admin.gkoin.dusun.index') }}" class="mt-3 inline-flex rounded-md border border-amber-300 px-3 py-1.5 text-sm font-medium text-amber-800 hover:bg-amber-100">
                            Buka menu Dusun
                        </a>
                    </div>
                @endforelse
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

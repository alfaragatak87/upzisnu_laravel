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
                G-KOIN: Rekap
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
                    <a href="{{ route('admin.gkoin.setoran.index', ['month' => $month, 'year' => $year]) }}" class="admin-tab">Setoran</a>
                    <a href="{{ route('admin.gkoin.rekap.index', ['month' => $month, 'year' => $year]) }}" class="admin-tab active">Rekap</a>
                    <a href="{{ route('admin.gkoin.public.index') }}" class="admin-tab">Publik G-KOIN</a>
                    <a href="{{ route('admin.backup.index') }}" class="admin-tab">Backup</a>
                </div>
            </div>

            <div class="admin-section">
                <div class="admin-section-body">
                <form method="GET" action="{{ route('admin.gkoin.rekap.index') }}" class="flex flex-wrap items-end gap-3">
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Bulan</label>
                        <input type="number" min="1" max="12" name="month" value="{{ $month }}" class="w-24 rounded-lg border-slate-300 shadow-sm">
                    </div>
                    <div>
                        <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Tahun</label>
                        <input type="number" min="2020" max="2100" name="year" value="{{ $year }}" class="w-28 rounded-lg border-slate-300 shadow-sm">
                    </div>
                    <button type="submit" class="admin-btn-primary">Terapkan</button>
                    <a
                        href="{{ route('admin.gkoin.rekap.export.monthly', ['month' => $month, 'year' => $year]) }}"
                        class="admin-btn-soft"
                    >
                        Unduh Bulanan (XLSX)
                    </a>
                    <a
                        href="{{ route('admin.gkoin.rekap.export.yearly', ['year' => $year]) }}"
                        class="admin-btn-soft"
                    >
                        Unduh Tahunan (XLSX)
                    </a>
                </form>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-5">
                <div class="admin-section p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Dusun</p>
                    <p class="mt-1 text-2xl font-semibold text-slate-900">{{ $totalDusun }}</p>
                </div>
                <div class="admin-section p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Sudah Setor</p>
                    <p class="mt-1 text-2xl font-semibold text-green-700">{{ $sudahSetor }}</p>
                </div>
                <div class="admin-section p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Belum Setor</p>
                    <p class="mt-1 text-2xl font-semibold text-yellow-700">{{ $belumSetor }}</p>
                </div>
                <div class="admin-section p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Capaian</p>
                    <p class="mt-1 text-2xl font-semibold text-indigo-700">{{ number_format((float) $capaian, 2) }}%</p>
                </div>
                <div class="admin-section p-4">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Nominal</p>
                    <p class="mt-1 text-xl font-semibold text-slate-900">Rp {{ number_format($totalNominal, 0, ',', '.') }}</p>
                </div>
            </div>

            @if($dusuns->count() === 0)
                <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
                    <p class="text-sm font-semibold text-amber-800">Belum ada data dusun</p>
                    <p class="mt-1 text-sm text-amber-700">Tambahkan dusun terlebih dahulu agar rekap bulanan dan tahunan bisa muncul.</p>
                    <a href="{{ route('admin.gkoin.dusun.index') }}" class="mt-3 inline-flex rounded-md border border-amber-300 px-3 py-1.5 text-sm font-medium text-amber-800 hover:bg-amber-100">
                        Buka menu Dusun
                    </a>
                </div>
            @else
                <div class="admin-table-wrap">
                    <div class="admin-section-head">
                        <h3 class="text-lg font-semibold text-slate-900">Rekap Per Dusun ({{ $monthLabel }})</h3>
                    </div>
                    <div class="admin-section-body">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Dusun</th>
                                <th>Nominal</th>
                                <th>Penyetor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dusuns as $index => $dusun)
                                @php($row = $setoranMap->get($dusun->id))
                                <tr class="border-b border-slate-100 hover:bg-slate-50">
                                    <td class="text-slate-600">{{ $index + 1 }}</td>
                                    <td class="font-medium text-slate-900">{{ $dusun->nama }}</td>
                                    <td class="text-slate-700">Rp {{ number_format($row->nominal ?? 0, 0, ',', '.') }}</td>
                                    <td class="text-slate-700">{{ $row->penyetor ?? '-' }}</td>
                                    <td>
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ ($row && ($row->nominal > 0)) ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                            {{ ($row && ($row->nominal > 0)) ? 'Sudah' : 'Belum' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    </div>
                </div>
            @endif

            <div class="admin-table-wrap">
                <div class="admin-section-head">
                    <h3 class="text-lg font-semibold text-slate-900">Ringkasan Tahunan ({{ $year }})</h3>
                </div>
                <div class="admin-section-body">
                <table class="admin-table max-w-md">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @for ($bulan = 1; $bulan <= 12; $bulan++)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="py-2 font-medium text-slate-700">{{ sprintf('%02d', $bulan) }}</td>
                                <td class="py-2 text-slate-900">Rp {{ number_format((int) ($yearlyTotals[$bulan] ?? 0), 0, ',', '.') }}</td>
                            </tr>
                        @endfor
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

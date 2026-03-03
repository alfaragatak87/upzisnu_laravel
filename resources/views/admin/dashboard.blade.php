<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                Dashboard Admin
            </h2>
            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700">
                Panel aktif
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="admin-page">
            <div class="admin-section">
                <div class="admin-section-body">
                    @php
                        $lastText = $lastBackupAt ? $lastBackupAt->format('d-m-Y H:i') : 'Belum pernah';
                        $isSuccess = ($backupStatus['status'] ?? null) === 'success';
                    @endphp
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Status Backup Terakhir</p>
                            <p class="mt-1 text-lg font-semibold {{ $isBackupFresh && $isSuccess ? 'text-emerald-700' : 'text-rose-700' }}">
                                {{ $isBackupFresh && $isSuccess ? 'Sehat' : 'Perlu perhatian' }}
                            </p>
                            <p class="mt-1 text-sm text-slate-600">Terakhir: {{ $lastText }}</p>
                            @if (!empty($backupStatus['message']))
                                <p class="mt-1 text-sm text-slate-500">Info: {{ $backupStatus['message'] }}</p>
                            @endif
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
                            <p>Jadwal otomatis berikutnya:</p>
                            <p class="font-semibold text-slate-900">{{ $nextBackupAt->translatedFormat('l, d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-surface p-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-indigo-700">Admin Center</p>
                <p class="mt-2 text-lg font-semibold text-slate-900">Selamat datang di panel admin LAZISNU</p>
                <p class="mt-1 text-sm text-slate-600">
                    Kelola data G-KOIN harian dari satu dashboard. Pilih menu utama di bawah untuk lanjut kerja.
                </p>
            </div>

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-6">
                <a href="{{ route('admin.gkoin.dusun.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md">
                    <div class="mb-4 inline-flex rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700">Master Data</div>
                    <p class="text-base font-semibold text-slate-900">Data Dusun G-KOIN</p>
                    <p class="mt-2 text-sm text-slate-500">Kelola dusun aktif (maksimal 6 dusun).</p>
                    <span class="mt-5 inline-flex items-center text-sm font-medium text-indigo-700">Buka menu →</span>
                </a>
                <a href="{{ route('admin.petugas.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md">
                    <div class="mb-4 inline-flex rounded-lg bg-fuchsia-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-fuchsia-700">Akses</div>
                    <p class="text-base font-semibold text-slate-900">Akun Petugas Dusun</p>
                    <p class="mt-2 text-sm text-slate-500">Aktif: {{ $petugasAktif }} • Nonaktif: {{ $petugasNonaktif }} • Total: {{ $petugasTotal }}</p>
                    <span class="mt-5 inline-flex items-center text-sm font-medium text-indigo-700">Buka menu →</span>
                </a>
                <a href="{{ route('admin.gkoin.setoran.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md">
                    <div class="mb-4 inline-flex rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-emerald-700">Transaksi</div>
                    <p class="text-base font-semibold text-slate-900">Input Setoran G-KOIN</p>
                    <p class="mt-2 text-sm text-slate-500">Input, update, dan hapus setoran per periode.</p>
                    <span class="mt-5 inline-flex items-center text-sm font-medium text-indigo-700">Buka menu →</span>
                </a>
                <a href="{{ route('admin.gkoin.rekap.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md">
                    <div class="mb-4 inline-flex rounded-lg bg-amber-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-amber-700">Laporan</div>
                    <p class="text-base font-semibold text-slate-900">Rekap G-KOIN</p>
                    <p class="mt-2 text-sm text-slate-500">Lihat ringkasan dan unduh laporan bulanan/tahunan.</p>
                    <span class="mt-5 inline-flex items-center text-sm font-medium text-indigo-700">Buka menu →</span>
                </a>
                <a href="{{ route('admin.gkoin.public.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md">
                    <div class="mb-4 inline-flex rounded-lg bg-cyan-50 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-cyan-700">Publik</div>
                    <p class="text-base font-semibold text-slate-900">Setting Halaman G-KOIN</p>
                    <p class="mt-2 text-sm text-slate-500">Atur judul dan deskripsi yang tampil di halaman publik G-KOIN.</p>
                    <span class="mt-5 inline-flex items-center text-sm font-medium text-indigo-700">Buka menu →</span>
                </a>
                <a href="{{ route('admin.backup.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-indigo-200 hover:shadow-md">
                    <div class="mb-4 inline-flex rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold uppercase tracking-wide text-slate-700">Sistem</div>
                    <p class="text-base font-semibold text-slate-900">Backup Mingguan</p>
                    <p class="mt-2 text-sm text-slate-500">Buat backup manual dan kelola file cadangan.</p>
                    <span class="mt-5 inline-flex items-center text-sm font-medium text-indigo-700">Buka menu →</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

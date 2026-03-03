<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                Backup Sistem
            </h2>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                Backup mingguan aktif
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-6xl space-y-6 sm:px-6 lg:px-8">
            <div class="admin-surface p-4">
                <div class="admin-tabs">
                    <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                    <a href="{{ route('admin.gkoin.dusun.index') }}" class="admin-tab">Dusun</a>
                    <a href="{{ route('admin.petugas.index') }}" class="admin-tab">Petugas</a>
                    <a href="{{ route('admin.gkoin.setoran.index') }}" class="admin-tab">Setoran</a>
                    <a href="{{ route('admin.gkoin.rekap.index') }}" class="admin-tab">Rekap</a>
                    <a href="{{ route('admin.backup.index') }}" class="admin-tab active">Backup</a>
                </div>
            </div>

            @if (!empty($backupStatus))
                @php($ok = ($backupStatus['status'] ?? null) === 'success')
                <div class="rounded-xl border px-4 py-3 text-sm {{ $ok ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-rose-200 bg-rose-50 text-rose-700' }}">
                    <p class="font-semibold">Status backup terakhir: {{ $ok ? 'Berhasil' : 'Gagal' }}</p>
                    <p class="mt-1">
                        Waktu:
                        {{ !empty($backupStatus['ran_at']) ? \Carbon\Carbon::parse($backupStatus['ran_at'])->format('d-m-Y H:i') : '-' }}
                        • Sumber: {{ $backupStatus['source'] ?? '-' }}
                        @if(!empty($backupStatus['file']))
                            • File: {{ $backupStatus['file'] }}
                        @endif
                    </p>
                </div>
            @endif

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
                <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
                    <div class="space-y-2">
                        <h3 class="text-lg font-semibold text-slate-900">Backup Manual</h3>
                        <p class="text-sm text-slate-600">Buat file backup database dan file upload saat ini.</p>
                        <p class="text-xs text-slate-500">Jadwal otomatis: setiap Minggu pukul 01:30.</p>
                        <p class="text-xs text-slate-500">Agar jadwal jalan di server: aktifkan cron `* * * * * php {{ base_path('artisan') }} schedule:run`.</p>
                    </div>
                    <form method="POST" action="{{ route('admin.backup.run') }}" class="flex flex-wrap items-end gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        @csrf
                        <div>
                            <label class="mb-1 block text-xs font-medium uppercase tracking-wide text-slate-500">Retensi File</label>
                            <input type="number" name="keep" min="1" max="24" value="8" class="w-24 rounded-lg border-slate-300 shadow-sm">
                        </div>
                        <button type="submit" class="admin-btn-primary min-w-[170px]">
                            Backup Sekarang
                        </button>
                    </form>
                </div>
                </div>
            </div>

            <div class="admin-table-wrap">
                <div class="admin-section-head">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-900">Riwayat File Backup</h3>
                        <span class="text-xs text-slate-500">Total file: {{ $files->count() }}</span>
                    </div>
                </div>
                <div class="admin-section-body">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nama File</th>
                            <th class="w-28">Ukuran</th>
                            <th class="w-40">Waktu</th>
                            <th class="w-44">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($files as $file)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="font-medium text-slate-800">{{ $file['name'] }}</td>
                                <td class="text-slate-600">{{ number_format($file['size'] / 1024, 1) }} KB</td>
                                <td class="text-slate-600">{{ \Carbon\Carbon::createFromTimestamp($file['modified_at'])->format('d-m-Y H:i') }}</td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <a
                                            href="{{ route('admin.backup.download', ['filename' => $file['name']]) }}"
                                            class="admin-btn-soft px-3 py-1.5"
                                        >
                                            Download
                                        </a>
                                        <form method="POST" action="{{ route('admin.backup.destroy', ['filename' => $file['name']]) }}" onsubmit="return confirm('Hapus file backup ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="admin-btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-500">Belum ada file backup.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

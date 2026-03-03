<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">
                G-KOIN: Data Dusun
            </h2>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                Maks {{ $maxDusun }} dusun
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="admin-page">
            <div class="admin-surface p-4">
                <div class="admin-tabs">
                    <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                    <a href="{{ route('admin.gkoin.dusun.index') }}" class="admin-tab active">Dusun</a>
                    <a href="{{ route('admin.petugas.index') }}" class="admin-tab">Petugas</a>
                    <a href="{{ route('admin.gkoin.setoran.index') }}" class="admin-tab">Setoran</a>
                    <a href="{{ route('admin.gkoin.rekap.index') }}" class="admin-tab">Rekap</a>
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
                <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">Tambah Dusun</h3>
                        <p class="mt-1 text-sm text-slate-600">
                            Maksimal dusun: {{ $maxDusun }} (saat ini {{ $dusuns->count() }}).
                        </p>
                    </div>

                    <form method="POST" action="{{ route('admin.gkoin.dusun.store') }}" class="flex w-full flex-wrap gap-3 lg:w-auto">
                        @csrf
                        <input
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Contoh: Krajan 1"
                            class="w-full rounded-lg border-slate-300 shadow-sm md:w-80"
                            required
                        >
                        <button
                            type="submit"
                            class="admin-btn-primary disabled:cursor-not-allowed disabled:border-slate-300 disabled:bg-slate-300"
                            @disabled($dusuns->count() >= $maxDusun)
                        >
                            Simpan Dusun
                        </button>
                    </form>
                </div>
                </div>
            </div>

            <div class="admin-table-wrap">
                <div class="admin-section-head">
                    <h3 class="text-lg font-semibold text-slate-900">Daftar Dusun</h3>
                </div>
                <div class="admin-section-body">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Dusun</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dusuns as $index => $dusun)
                            <tr class="border-b border-slate-100 hover:bg-slate-50">
                                <td class="text-slate-600">{{ $index + 1 }}</td>
                                <td class="font-medium text-slate-900">{{ $dusun->nama }}</td>
                                <td>
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $dusun->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $dusun->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="{{ route('admin.gkoin.dusun.destroy', $dusun) }}" onsubmit="return confirm('Hapus dusun ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-slate-500">Belum ada dusun.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                </div>
            </div>

            <div class="admin-section">
                <div class="admin-section-head">
                    <h3 class="text-lg font-semibold text-slate-900">Akun Petugas Per Dusun</h3>
                    <p class="mt-1 text-sm text-slate-500">Setiap dusun maksimal 1 akun petugas (akses terbatas untuk setor dan cek status dusun sendiri).</p>
                    <p class="mt-1 text-xs text-slate-500">Pembuatan akun otomatis: password default <span class="font-semibold text-slate-700">12345678</span>.</p>
                </div>
                <div class="admin-section-body">
                    <div class="space-y-4">
                        @forelse ($dusuns as $dusun)
                            @php($petugas = $petugasMap->get($dusun->id))
                            <div class="rounded-xl border border-slate-200 p-4">
                                <div class="mb-3 flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-semibold text-slate-900">{{ $dusun->nama }}</p>
                                    @if ($petugas)
                                        <div class="flex items-center gap-2">
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-700">
                                                Username: {{ \Illuminate\Support\Str::before($petugas->email, '@') }}
                                            </span>
                                            <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $petugas->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                                {{ $petugas->is_active ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                    @else
                                        <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">
                                            Belum ada akun petugas
                                        </span>
                                    @endif
                                </div>
                                @if ($petugas)
                                    <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-600">
                                        Username login: <span class="font-semibold text-slate-900">{{ \Illuminate\Support\Str::before($petugas->email, '@') }}</span>
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('admin.gkoin.dusun.petugas.upsert', $dusun) }}" class="mt-3">
                                    @csrf
                                    <button type="submit" class="admin-btn-primary">
                                        {{ $petugas ? 'Reset Password ke 12345678' : 'Buat Akun Otomatis' }}
                                    </button>
                                </form>

                                @if ($petugas)
                                    <form method="POST" action="{{ route('admin.gkoin.dusun.petugas.destroy', $dusun) }}" class="mt-3">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-danger" onclick="return confirm('Hapus akun petugas untuk {{ $dusun->nama }}?');">
                                            Hapus Akun Petugas
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">Belum ada dusun. Tambahkan dusun dulu untuk membuat akun petugas.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

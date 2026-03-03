<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-slate-900 leading-tight">Manajemen Petugas Dusun</h2>
            <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-medium text-indigo-700">
                Kontrol akses petugas
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="admin-page space-y-6">
            <div class="admin-surface p-4">
                <div class="admin-tabs">
                    <a href="{{ route('admin.dashboard') }}" class="admin-tab">Dashboard</a>
                    <a href="{{ route('admin.gkoin.dusun.index') }}" class="admin-tab">Dusun</a>
                    <a href="{{ route('admin.petugas.index') }}" class="admin-tab active">Petugas</a>
                    <a href="{{ route('admin.gkoin.setoran.index') }}" class="admin-tab">Setoran</a>
                    <a href="{{ route('admin.gkoin.rekap.index') }}" class="admin-tab">Rekap</a>
                    <a href="{{ route('admin.backup.index') }}" class="admin-tab">Backup</a>
                </div>
            </div>

            @if (session('status'))
                <div class="admin-alert-ok">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="admin-alert-err">{{ $errors->first() }}</div>
            @endif

            <div class="admin-table-wrap">
                <div class="admin-section-head">
                    <h3 class="text-lg font-semibold text-slate-900">Daftar Akun Petugas</h3>
                </div>
                <div class="admin-section-body">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Nama Petugas</th>
                                <th>Username</th>
                                <th>Dusun</th>
                                <th>Status</th>
                                <th>Terakhir Update</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($petugas as $item)
                                <tr class="border-b border-slate-100 hover:bg-slate-50">
                                    <td class="font-medium text-slate-900">{{ $item->name }}</td>
                                    <td class="text-slate-700">{{ \Illuminate\Support\Str::before($item->email, '@') }}</td>
                                    <td class="text-slate-700">{{ $item->gkoinDusun?->nama ?? '-' }}</td>
                                    <td>
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                            {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-slate-600">{{ optional($item->updated_at)->format('d-m-Y H:i') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.petugas.toggle', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="{{ $item->is_active ? 'admin-btn-danger' : 'admin-btn-soft' }}">
                                                {{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-500">Belum ada akun petugas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

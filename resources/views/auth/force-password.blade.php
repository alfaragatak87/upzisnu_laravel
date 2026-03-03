<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-900 leading-tight">Wajib Ganti Password</h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-xl px-4 sm:px-6 lg:px-8">
            <div class="admin-section">
                <div class="admin-section-body space-y-4">
                    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                        Demi keamanan akun, Anda wajib mengganti password default sebelum melanjutkan.
                    </div>

                    @if ($errors->any())
                        <div class="admin-alert-err">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.force.update') }}" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div>
                            <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password Baru</label>
                            <input id="password" type="password" name="password" required class="w-full rounded-lg border-slate-300 shadow-sm">
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-slate-700">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required class="w-full rounded-lg border-slate-300 shadow-sm">
                        </div>

                        <button type="submit" class="admin-btn-primary w-full">Simpan Password Baru</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

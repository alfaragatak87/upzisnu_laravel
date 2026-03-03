<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-gray-100 text-gray-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-xl bg-white border border-gray-200 shadow-sm rounded-2xl p-8">
            <p class="text-sm font-semibold text-red-600">Error 403</p>
            <h1 class="mt-2 text-2xl font-bold">Akses Ditolak</h1>
            <p class="mt-3 text-gray-600">
                Halaman ini hanya bisa diakses oleh akun admin.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white">
                        Kembali ke Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="inline-flex items-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white">
                        Login
                    </a>
                @endauth
                <a href="{{ url('/') }}" class="inline-flex items-center rounded-lg border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700">
                    Ke Beranda
                </a>
            </div>
        </div>
    </div>
</body>
</html>

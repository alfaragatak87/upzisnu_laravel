<?php

use App\Http\Controllers\Admin\BackupController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GkoinController;
use App\Http\Controllers\Admin\PetugasController;
use App\Http\Controllers\Auth\ForcePasswordController;
use App\Http\Controllers\Petugas\SetoranController as PetugasSetoranController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [PublicPageController::class, 'home'])->name('public.home');
Route::get('/program', [PublicPageController::class, 'program'])->name('public.program');
Route::get('/berita', [PublicPageController::class, 'berita'])->name('public.berita');
Route::get('/galeri', [PublicPageController::class, 'galeri'])->name('public.galeri');
Route::get('/tentang', [PublicPageController::class, 'tentang'])->name('public.tentang');
Route::get('/donasi', [PublicPageController::class, 'donasi'])->name('public.donasi');
Route::get('/kontak', [PublicPageController::class, 'kontak'])->name('public.kontak');
Route::get('/gkoin', [PublicPageController::class, 'gkoin'])->name('public.gkoin');

Route::middleware(['auth', 'verified', 'must_change_password'])->get('/dashboard', function () {
    $user = auth()->user();

    if ($user->is_admin) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->isPetugasDusun()) {
        return redirect()->route('petugas.setoran.index');
    }

    return redirect()->route('profile.edit');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/akun/ganti-password-wajib', [ForcePasswordController::class, 'edit'])->name('password.force.edit');
    Route::put('/akun/ganti-password-wajib', [ForcePasswordController::class, 'update'])->name('password.force.update');
});

Route::middleware(['auth', 'must_change_password'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'must_change_password', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/gkoin/dusun', [GkoinController::class, 'dusunIndex'])->name('gkoin.dusun.index');
    Route::post('/gkoin/dusun', [GkoinController::class, 'dusunStore'])->name('gkoin.dusun.store');
    Route::post('/gkoin/dusun/{dusun}/petugas', [GkoinController::class, 'petugasUpsert'])->name('gkoin.dusun.petugas.upsert');
    Route::delete('/gkoin/dusun/{dusun}/petugas', [GkoinController::class, 'petugasDestroy'])->name('gkoin.dusun.petugas.destroy');
    Route::delete('/gkoin/dusun/{dusun}', [GkoinController::class, 'dusunDestroy'])->name('gkoin.dusun.destroy');
    Route::get('/gkoin/publik', [GkoinController::class, 'publicIndex'])->name('gkoin.public.index');
    Route::put('/gkoin/publik', [GkoinController::class, 'publicUpdate'])->middleware('main_admin')->name('gkoin.public.update');

    Route::get('/gkoin/setoran', [GkoinController::class, 'setoranIndex'])->name('gkoin.setoran.index');
    Route::post('/gkoin/setoran', [GkoinController::class, 'setoranStore'])->name('gkoin.setoran.store');
    Route::delete('/gkoin/setoran/{setoran}', [GkoinController::class, 'setoranDestroy'])->name('gkoin.setoran.destroy');

    Route::get('/gkoin/rekap', [GkoinController::class, 'rekapIndex'])->name('gkoin.rekap.index');
    Route::get('/gkoin/rekap/export/bulanan', [GkoinController::class, 'rekapExportMonthly'])->name('gkoin.rekap.export.monthly');
    Route::get('/gkoin/rekap/export/tahunan', [GkoinController::class, 'rekapExportYearly'])->name('gkoin.rekap.export.yearly');

    Route::get('/petugas', [PetugasController::class, 'index'])->name('petugas.index');
    Route::patch('/petugas/{user}/toggle', [PetugasController::class, 'toggle'])->name('petugas.toggle');

    Route::get('/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/backup/run', [BackupController::class, 'run'])->name('backup.run');
    Route::get('/backup/download/{filename}', [BackupController::class, 'download'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('backup.download');
    Route::delete('/backup/{filename}', [BackupController::class, 'destroy'])
        ->where('filename', '[A-Za-z0-9._-]+')
        ->name('backup.destroy');
});

Route::middleware(['auth', 'verified', 'must_change_password', 'petugas'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/setoran', [PetugasSetoranController::class, 'index'])->name('setoran.index');
    Route::post('/setoran', [PetugasSetoranController::class, 'store'])->name('setoran.store');
});

require __DIR__.'/auth.php';

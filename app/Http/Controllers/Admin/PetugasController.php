<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PetugasController extends Controller
{
    public function index(): View
    {
        $petugas = User::with('gkoinDusun')
            ->where('is_admin', false)
            ->whereNotNull('gkoin_dusun_id')
            ->orderBy('gkoin_dusun_id')
            ->orderBy('name')
            ->get();

        return view('admin.petugas.index', [
            'petugas' => $petugas,
        ]);
    }

    public function toggle(User $user): RedirectResponse
    {
        abort_if($user->is_admin, 403);
        abort_if(is_null($user->gkoin_dusun_id), 403);

        $user->is_active = ! $user->is_active;
        $user->save();

        return redirect()
            ->route('admin.petugas.index')
            ->with('status', 'Status akun petugas berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\BackupStatusStore;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $backupStatus = BackupStatusStore::read();

        $lastBackupAt = null;
        if (! empty($backupStatus['ran_at'])) {
            try {
                $lastBackupAt = Carbon::parse((string) $backupStatus['ran_at']);
            } catch (\Throwable $e) {
                $lastBackupAt = null;
            }
        }

        if (! $lastBackupAt) {
            $backupDir = storage_path('app/backups');
            if (File::isDirectory($backupDir)) {
                $latest = collect(File::files($backupDir))
                    ->filter(fn ($f) => str_ends_with($f->getFilename(), '.zip'))
                    ->sortByDesc(fn ($f) => $f->getMTime())
                    ->first();

                if ($latest) {
                    $lastBackupAt = Carbon::createFromTimestamp($latest->getMTime());
                }
            }
        }

        $isBackupFresh = $lastBackupAt ? $lastBackupAt->diffInDays(now()) <= 8 : false;
        $nextBackupAt = now()->next(Carbon::SUNDAY)->setTime(1, 30);

        $petugasUsers = User::where('is_admin', false)
            ->whereNotNull('gkoin_dusun_id')
            ->get();

        return view('admin.dashboard', [
            'backupStatus' => $backupStatus,
            'lastBackupAt' => $lastBackupAt,
            'nextBackupAt' => $nextBackupAt,
            'isBackupFresh' => $isBackupFresh,
            'petugasTotal' => $petugasUsers->count(),
            'petugasAktif' => $petugasUsers->where('is_active', true)->count(),
            'petugasNonaktif' => $petugasUsers->where('is_active', false)->count(),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\BackupStatusStore;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function index(): View
    {
        $backupDir = storage_path('app/backups');
        File::ensureDirectoryExists($backupDir);

        $files = collect(File::files($backupDir))
            ->filter(fn ($file) => str_ends_with($file->getFilename(), '.zip'))
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->map(function ($file) {
                return [
                    'name' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'modified_at' => $file->getMTime(),
                ];
            })
            ->values();

        return view('admin.backup.index', [
            'files' => $files,
            'backupStatus' => BackupStatusStore::read(),
        ]);
    }

    public function run(Request $request): RedirectResponse
    {
        $keep = (int) $request->input('keep', 8);
        $keep = max(1, min(24, $keep));

        try {
            $exitCode = Artisan::call('app:backup-weekly', [
                '--keep' => $keep,
                '--source' => 'manual',
            ]);
            if ($exitCode !== 0) {
                $output = trim(Artisan::output());

                return redirect()
                    ->route('admin.backup.index')
                    ->withErrors(['backup' => 'Backup gagal dijalankan.'.($output !== '' ? ' Detail: '.$output : '')]);
            }
        } catch (\Throwable $e) {
            return redirect()
                ->route('admin.backup.index')
                ->withErrors(['backup' => 'Backup gagal dijalankan: '.$e->getMessage()]);
        }

        return redirect()
            ->route('admin.backup.index')
            ->with('status', 'Backup berhasil dijalankan.');
    }

    public function download(string $filename): BinaryFileResponse
    {
        $path = $this->resolveBackupPath($filename);

        abort_unless(File::exists($path), 404, 'File backup tidak ditemukan.');

        return response()->download($path, basename($path));
    }

    public function destroy(string $filename): RedirectResponse
    {
        $path = $this->resolveBackupPath($filename);

        if (! File::exists($path)) {
            return redirect()
                ->route('admin.backup.index')
                ->withErrors(['backup' => 'File backup tidak ditemukan.']);
        }

        File::delete($path);

        return redirect()
            ->route('admin.backup.index')
            ->with('status', 'File backup berhasil dihapus.');
    }

    private function resolveBackupPath(string $filename): string
    {
        $clean = basename($filename);
        abort_unless($clean === $filename, 404);
        abort_unless(str_ends_with($clean, '.zip'), 404);

        return storage_path('app/backups/'.$clean);
    }
}

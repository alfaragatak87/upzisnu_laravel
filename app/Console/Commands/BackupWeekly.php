<?php

namespace App\Console\Commands;

use App\Support\BackupStatusStore;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Symfony\Component\Process\Process;
use ZipArchive;

class BackupWeekly extends Command
{
    protected $signature = 'app:backup-weekly
        {--keep=8 : Jumlah backup ZIP yang disimpan}
        {--source=scheduled : Sumber proses backup (scheduled/manual)}';

    protected $description = 'Membuat backup mingguan (database + upload) dalam file ZIP.';

    public function handle(): int
    {
        $backupRoot = storage_path('app/backups');
        File::ensureDirectoryExists($backupRoot);
        $source = in_array($this->option('source'), ['manual', 'scheduled'], true)
            ? (string) $this->option('source')
            : 'scheduled';

        $timestamp = now()->format('Ymd_His');
        $tempDir = $backupRoot.DIRECTORY_SEPARATOR.'tmp_'.$timestamp;
        File::ensureDirectoryExists($tempDir);

        $dbFile = $tempDir.DIRECTORY_SEPARATOR.'database.sql';
        $zipFile = $backupRoot.DIRECTORY_SEPARATOR."backup_{$timestamp}.zip";

        try {
            $this->dumpDatabase($dbFile);
            $this->buildZip($zipFile, $dbFile);
            $this->cleanupOldBackups($backupRoot, (int) $this->option('keep'));

            BackupStatusStore::write([
                'status' => 'success',
                'source' => $source,
                'file' => basename($zipFile),
                'keep' => (int) $this->option('keep'),
                'message' => 'Backup selesai tanpa error.',
                'ran_at' => now()->toIso8601String(),
            ]);

            $this->info("Backup berhasil: {$zipFile}");
        } catch (\Throwable $e) {
            BackupStatusStore::write([
                'status' => 'failed',
                'source' => $source,
                'file' => null,
                'keep' => (int) $this->option('keep'),
                'message' => $e->getMessage(),
                'ran_at' => now()->toIso8601String(),
            ]);
            $this->error('Backup gagal: '.$e->getMessage());

            return self::FAILURE;
        } finally {
            File::deleteDirectory($tempDir);
        }

        return self::SUCCESS;
    }

    private function dumpDatabase(string $targetFile): void
    {
        $config = config('database.connections.'.config('database.default'));

        if (($config['driver'] ?? null) !== 'mysql') {
            throw new \RuntimeException('Driver database saat ini bukan mysql.');
        }

        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (string) ($config['port'] ?? '3306');
        $database = (string) ($config['database'] ?? '');
        $username = (string) ($config['username'] ?? '');
        $password = (string) ($config['password'] ?? '');

        if ($database === '' || $username === '') {
            throw new \RuntimeException('Konfigurasi database belum lengkap.');
        }

        $command = [
            'mysqldump',
            '--single-transaction',
            '--quick',
            '--skip-lock-tables',
            "--host={$host}",
            "--port={$port}",
            "--user={$username}",
            $database,
        ];

        $process = new Process($command);
        $process->setTimeout(300);
        $process->setEnv(['MYSQL_PWD' => $password]);
        $process->mustRun();

        File::put($targetFile, $process->getOutput());
    }

    private function buildZip(string $zipFile, string $dbFile): void
    {
        $zip = new ZipArchive;
        $opened = $zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($opened !== true) {
            throw new \RuntimeException('Tidak bisa membuat file ZIP backup.');
        }

        $zip->addFile($dbFile, 'database/database.sql');

        $filesCount = 0;
        $filesCount += $this->addDirectoryToZip($zip, public_path('uploads'), 'files/public_uploads');
        $filesCount += $this->addDirectoryToZip($zip, storage_path('app/public'), 'files/storage_public');

        $manifest = [
            'generated_at' => now()->toIso8601String(),
            'app_name' => config('app.name'),
            'app_env' => config('app.env'),
            'database' => config('database.connections.'.config('database.default').'.database'),
            'files_count' => $filesCount,
        ];

        $zip->addFromString(
            'manifest.json',
            json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES)
        );

        $zip->close();
    }

    private function addDirectoryToZip(ZipArchive $zip, string $directory, string $zipPrefix): int
    {
        if (! is_dir($directory)) {
            return 0;
        }

        $count = 0;
        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($directory, \FilesystemIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::SELF_FIRST
        );

        foreach ($iterator as $file) {
            if (! $file->isFile()) {
                continue;
            }

            $realPath = $file->getRealPath();
            if ($realPath === false) {
                continue;
            }

            $relativePath = ltrim(str_replace($directory, '', $realPath), DIRECTORY_SEPARATOR);
            $zip->addFile($realPath, $zipPrefix.'/'.str_replace(DIRECTORY_SEPARATOR, '/', $relativePath));
            $count++;
        }

        return $count;
    }

    private function cleanupOldBackups(string $backupRoot, int $keep): void
    {
        $keep = max(1, $keep);

        $zipFiles = collect(File::files($backupRoot))
            ->filter(fn ($file) => str_ends_with($file->getFilename(), '.zip'))
            ->sortByDesc(fn ($file) => $file->getMTime())
            ->values();

        if ($zipFiles->count() <= $keep) {
            return;
        }

        $zipFiles->slice($keep)->each(function ($file): void {
            File::delete($file->getRealPath());
        });
    }
}

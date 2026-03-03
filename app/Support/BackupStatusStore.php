<?php

namespace App\Support;

use Illuminate\Support\Facades\File;

class BackupStatusStore
{
    private static function path(): string
    {
        return storage_path('app/backups/status.json');
    }

    public static function read(): array
    {
        $path = self::path();
        if (! File::exists($path)) {
            return [];
        }

        $json = File::get($path);
        $data = json_decode($json, true);

        return is_array($data) ? $data : [];
    }

    public static function write(array $payload): void
    {
        $path = self::path();
        File::ensureDirectoryExists(dirname($path));

        $default = [
            'status' => 'unknown',
            'source' => 'unknown',
            'message' => null,
            'file' => null,
            'ran_at' => now()->toIso8601String(),
        ];

        File::put($path, json_encode(array_merge($default, $payload), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }
}

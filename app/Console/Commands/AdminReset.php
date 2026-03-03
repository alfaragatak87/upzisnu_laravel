<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminReset extends Command
{
    protected $signature = 'app:admin-reset
        {email : Email admin utama}
        {--name=Admin Utama : Nama admin utama}
        {--password=050105 : Password admin utama}';

    protected $description = 'Membuat atau reset akun admin utama agar bisa login kembali.';

    public function handle(): int
    {
        $email = trim((string) $this->argument('email'));
        $name = trim((string) $this->option('name'));
        $password = (string) $this->option('password');

        if ($email === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email tidak valid.');

            return self::FAILURE;
        }

        if ($name === '') {
            $name = 'Admin Utama';
        }

        if (mb_strlen($password) < 6) {
            $this->error('Password minimal 6 karakter.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();

        if (! $user) {
            $user = new User;
            $user->email = $email;
            $mode = 'created';
        } else {
            $mode = 'updated';
        }

        $user->name = $name;
        $user->password = Hash::make($password);
        $user->is_admin = true;
        $user->is_main_admin = true;
        $user->is_active = true;
        $user->must_change_password = false;
        $user->gkoin_dusun_id = null;
        $user->email_verified_at = now();
        $user->save();

        $this->info('Akun admin utama berhasil '.$mode.'.');
        $this->line('Email : '.$email);
        $this->line('Nama  : '.$user->name);
        $this->line('Status: admin aktif + main admin');

        return self::SUCCESS;
    }
}


<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = env('ADMIN_NAME', 'Muhammad Alfatih');
        $email = env('ADMIN_EMAIL', 's.s.6624844@gmail.com');
        $password = env('ADMIN_PASSWORD', '050105');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'is_admin' => true,
                'is_main_admin' => true,
                'is_active' => true,
                'must_change_password' => false,
                'gkoin_dusun_id' => null,
                'email_verified_at' => now(),
            ]
        );
    }
}

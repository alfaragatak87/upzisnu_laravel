<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_main_admin')->default(false)->after('is_admin');
            $table->index('is_main_admin');
        });

        $mainEmail = (string) env('ADMIN_EMAIL', 's.s.6624844@gmail.com');

        if ($mainEmail !== '') {
            DB::table('users')
                ->where('email', $mainEmail)
                ->update(['is_main_admin' => true]);
        }

        $hasMain = DB::table('users')->where('is_main_admin', true)->exists();
        if (! $hasMain) {
            $firstAdminId = DB::table('users')
                ->where('is_admin', true)
                ->orderBy('id')
                ->value('id');

            if (! is_null($firstAdminId)) {
                DB::table('users')
                    ->where('id', $firstAdminId)
                    ->update(['is_main_admin' => true]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['is_main_admin']);
            $table->dropColumn('is_main_admin');
        });
    }
};

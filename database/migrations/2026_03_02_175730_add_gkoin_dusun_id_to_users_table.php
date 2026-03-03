<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('gkoin_dusun_id')
                ->nullable()
                ->after('is_admin')
                ->constrained('gkoin_dusuns')
                ->nullOnDelete();
            $table->unique('gkoin_dusun_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['gkoin_dusun_id']);
            $table->dropConstrainedForeignId('gkoin_dusun_id');
        });
    }
};

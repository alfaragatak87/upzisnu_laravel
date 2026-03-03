<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('is_admin');
            $table->boolean('must_change_password')->default(false)->after('is_active');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index(['is_admin', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['is_admin', 'is_active']);
            $table->dropColumn(['is_active', 'must_change_password']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('gkoin_public_settings', function (Blueprint $table) {
            $table->id();
            $table->string('badge_text', 120)->default('Gerakan KOIN NU Peduli');
            $table->string('hero_title', 180)->default('Program G-KOIN');
            $table->text('hero_description')->nullable();
            $table->string('info_title', 150)->default('Kaleng G-KOIN');
            $table->text('info_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gkoin_public_settings');
    }
};

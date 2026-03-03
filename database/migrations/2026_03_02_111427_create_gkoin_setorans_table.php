<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gkoin_setorans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dusun_id')->constrained('gkoin_dusuns')->cascadeOnDelete();
            $table->unsignedTinyInteger('bulan');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedBigInteger('nominal')->default(0);
            $table->string('penyetor', 120)->nullable();
            $table->date('tanggal_setor')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['dusun_id', 'bulan', 'tahun']);
            $table->index(['tahun', 'bulan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gkoin_setorans');
    }
};

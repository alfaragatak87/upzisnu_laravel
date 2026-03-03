<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GkoinSetoran extends Model
{
    use HasFactory;

    protected $fillable = [
        'dusun_id',
        'bulan',
        'tahun',
        'nominal',
        'penyetor',
        'tanggal_setor',
        'catatan',
    ];

    protected $casts = [
        'tanggal_setor' => 'date',
    ];

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(GkoinDusun::class, 'dusun_id');
    }
}

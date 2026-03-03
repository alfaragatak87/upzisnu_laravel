<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GkoinDusun extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'is_active',
    ];

    public function setorans(): HasMany
    {
        return $this->hasMany(GkoinSetoran::class, 'dusun_id');
    }

    public function petugas(): HasOne
    {
        return $this->hasOne(User::class, 'gkoin_dusun_id');
    }
}

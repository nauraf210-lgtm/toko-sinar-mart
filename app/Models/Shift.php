<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shift extends Model
{
    protected $table = 'shift';

    protected $fillable = [
        'kasir_id',
        'waktu_buka',
        'modal_awal',
        'waktu_tutup',
        'uang_fisik_akhir',
        'selisih',
        'status',
        'catatan_klarifikasi',
    ];

    public function kasir(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'kasir_id');
    }

    public function transaksis(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'shift_id');
    }
}
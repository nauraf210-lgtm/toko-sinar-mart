<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JejakPerubahan extends Model
{
    protected $table = 'jejak_perubahan';

    protected $fillable = [
        'waktu',
        'pengguna_id',
        'tabel',
        'aksi',
        'nilai_lama',
        'nilai_baru',
        'alasan',
    ];
}
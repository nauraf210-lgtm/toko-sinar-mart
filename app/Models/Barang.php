<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'satuan',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function isStokMenipis(): bool
    {
        return $this->aktif && $this->stok < $this->stok_minimum;
    }
}
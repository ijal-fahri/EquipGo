<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alat extends Model
{
    protected $table = 'alats';

    protected $fillable = [
        'nama_alat',
        'kategori_id',
        'foto_alat',
        'deskripsi',
        'harga_sewa',
        'stok_total',
        'stok_tersedia',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}

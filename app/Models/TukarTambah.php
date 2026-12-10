<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TukarTambah extends Model
{
    protected $table = 'tukar_tambah';

    protected $fillable = [
        'nama',
        'no_whatsapp',
        'email',
        'model_lama',
        'storage',
        'battery_health',
        'warna',
        'kondisi_fisik',
        'kelengkapan',
        'kondisi_fungsi',
        'foto_iphone',
        'model_tujuan',
        'storage_tujuan',
        'catatan',
        'status',
    ];

    protected $casts = [
        'foto_iphone' => 'array',
    ];
}

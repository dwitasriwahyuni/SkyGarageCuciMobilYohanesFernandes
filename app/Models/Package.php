<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
        'estimasi_menit',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'estimasi_menit' => 'integer',
        'is_active' => 'boolean',
    ];
}

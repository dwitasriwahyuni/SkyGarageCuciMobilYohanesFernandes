<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'nama_paket',
        'deskripsi',
        'harga',
        'estimasi_menit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'estimasi_menit' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function washQueues(): HasMany
    {
        return $this->hasMany(WashQueue::class);
    }
}

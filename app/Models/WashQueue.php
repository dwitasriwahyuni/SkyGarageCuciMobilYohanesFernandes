<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class WashQueue extends Model
{
    protected $fillable = [
        'kode_antrean',
        'customer_id',
        'package_id',
        'plat_nomor',
        'tanggal_antrean',
        'waktu_diminta',
        'status',
        'started_at',
        'finished_at',
        'wa_notified_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_antrean' => 'date',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
            'wa_notified_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}

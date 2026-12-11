<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'nama_pelanggan',
        'no_wa',
        'email',
        'alamat',
    ];

    public function washQueues(): HasMany
    {
        return $this->hasMany(WashQueue::class);
    }
}

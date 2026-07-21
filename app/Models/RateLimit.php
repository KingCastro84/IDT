<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateLimit extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'ip_address',
        'endpoint',
        'request_at',
    ];

    protected function casts(): array
    {
        return [
            'request_at' => 'datetime',
        ];
    }
}

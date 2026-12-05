<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrDownload extends Model
{
    protected $table = 'qr_downloads';
    protected $primaryKey = 'id_qr_downloads';
    public $timestamps = false;

    protected $guarded = [];

    protected $hidden = [
        'token_hash',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
}
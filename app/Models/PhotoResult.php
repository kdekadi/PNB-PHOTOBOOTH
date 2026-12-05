<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoResult extends Model
{
    protected $table = 'photo_results';
    protected $primaryKey = 'id_photo_results';
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }
}
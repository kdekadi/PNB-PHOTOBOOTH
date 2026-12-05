<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Frame extends Model
{
    protected $table = 'frames';
    protected $primaryKey = 'id_frames';

    protected $fillable = [
        'id_users',
        'id_categories',
        'name',
        'storage_path',
        'layout',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
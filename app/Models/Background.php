<?php

// namespace App\Models;

// use Illuminate\Database\Eloquent\Model;

// class Background extends Model
// {
//     protected $table = 'backgrounds';
//     protected $primaryKey = 'id_backgrounds';

//     protected $fillable = [
//         'id_users',
//         'id_categories', 
//         'name',
//         'storage_path', 
//         'is_active',
//     ];

//     protected $casts = ['is_active' => 'boolean'];
// }



namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Background extends Model
{
    protected $table = 'backgrounds';
    protected $primaryKey = 'id_backgrounds';

    protected $fillable = [
        'id_users',
        'id_categories',
        'name',
        'storage_path',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }
}
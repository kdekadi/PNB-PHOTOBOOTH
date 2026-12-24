<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageVisit extends Model
{
    protected $table = 'page_visits';

    protected $primaryKey = 'id_page_visits';

    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'visited_date' => 'date',
        ];
    }
}

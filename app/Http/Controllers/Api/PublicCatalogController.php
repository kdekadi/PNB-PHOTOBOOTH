<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

// Katalog untuk pengunjung (tanpa login).
// Hanya data aktif dan kolom terbatas: tidak ada id_users, is_active, atau timestamp.
class PublicCatalogController extends Controller
{
    // GET /api/public/backgrounds
    public function backgrounds()
    {
        $rows = DB::table('backgrounds')
            ->join('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->where('backgrounds.is_active', true)
            ->select(
                'backgrounds.id_backgrounds',
                'backgrounds.name',
                'backgrounds.storage_path',
                'categories.name as category_name'
            )
            ->orderBy('backgrounds.name')
            ->get();

        return response()->json(['data' => $rows]);
    }

    // GET /api/public/frames
    public function frames()
    {
        $rows = DB::table('frames')
            ->join('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->where('frames.is_active', true)
            ->select(
                'frames.id_frame',
                'frames.name',
                'frames.storage_path',
                'frames.layout',
                'categories.name as category_name'
            )
            ->orderBy('frames.name')
            ->get();

        return response()->json(['data' => $rows]);
    }
}
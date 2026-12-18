<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ManagesCatalogAssets;
use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    use ManagesCatalogAssets;

    // GET /api/admin/bootstrap — satu endpoint untuk memuat ringkasan & katalog admin
    public function bootstrap(Request $request)
    {
        $user = $request->user();

        $categories = CatalogCache::rememberRows(CatalogCache::CATEGORIES_ALL, function () {
            return DB::table('categories')
                ->select('id_categories', 'name', 'type')
                ->orderBy('name')
                ->get();
        });

        $frames = CatalogCache::rememberRows(CatalogCache::FRAMES_ADMIN, function () {
            return DB::table('frames')
                ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
                ->select('frames.*', 'categories.name as category_name')
                ->orderBy('frames.id_frames')
                ->get();
        });

        $backgrounds = CatalogCache::rememberRows(CatalogCache::BACKGROUNDS_ADMIN, function () {
            return DB::table('backgrounds')
                ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
                ->select('backgrounds.*', 'categories.name as category_name')
                ->orderBy('backgrounds.id_backgrounds')
                ->get();
        });

        $galleryCount = CatalogCache::rememberInt(CatalogCache::GALLERY_PUBLIC_COUNT, function () {
            return DB::table('photo_results')
                ->where('is_gallery_public', true)
                ->whereNotNull('storage_path')
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->count();
        });

        return response()->json([
            'user' => [
                'id_users' => $user->id_users,
                'name'     => $user->name,
                'email'    => $user->email,
            ],
            'categories'    => $categories->values(),
            'frames'        => $this->withImageUrlCollection($frames),
            'backgrounds'   => $this->withImageUrlCollection($backgrounds),
            'gallery_count' => $galleryCount,
        ]);
    }
}

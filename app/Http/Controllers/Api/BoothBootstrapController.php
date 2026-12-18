<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ManagesCatalogAssets;
use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class BoothBootstrapController extends Controller
{
    use ManagesCatalogAssets;

    /**
     * @return array{categories: array<int, object>, frames: array<int, object>, backgrounds: array<int, object>}
     */
    public function buildPayload(): array
    {
        $categories = CatalogCache::rememberRows(CatalogCache::CATEGORIES_ALL, function () {
            return DB::table('categories')
                ->select('id_categories', 'name', 'type')
                ->orderBy('name')
                ->get();
        });

        $frames = CatalogCache::rememberRows(CatalogCache::FRAMES_PUBLIC, function () {
            return DB::table('frames')
                ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
                ->where('frames.is_active', true)
                ->select(
                    'frames.id_frames',
                    'frames.name',
                    'frames.storage_path',
                    'frames.layout',
                    'frames.id_categories',
                    'categories.name as category_name'
                )
                ->orderBy('frames.id_frames')
                ->get();
        });

        $backgrounds = CatalogCache::rememberRows(CatalogCache::BACKGROUNDS_PUBLIC, function () {
            return DB::table('backgrounds')
                ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
                ->where('backgrounds.is_active', true)
                ->select(
                    'backgrounds.id_backgrounds',
                    'backgrounds.name',
                    'backgrounds.storage_path',
                    'backgrounds.id_categories',
                    'categories.name as category_name'
                )
                ->orderBy('backgrounds.id_backgrounds')
                ->get();
        });

        return [
            'categories'  => $categories->values()->all(),
            'frames'      => $this->withImageUrlCollection($frames)->values()->all(),
            'backgrounds' => $this->withImageUrlCollection($backgrounds)->values()->all(),
        ];
    }

    /**
     * Returns cached payload immediately only when all three catalog keys are warm,
     * preventing SSR page load from blocking on cold remote database queries.
     *
     * @return array{categories: array<int, object>, frames: array<int, object>, backgrounds: array<int, object>}|null
     */
    public function warmPayloadIfCached(): ?array
    {
        if (
            ! Cache::has(CatalogCache::CATEGORIES_ALL)
            || ! Cache::has(CatalogCache::FRAMES_PUBLIC)
            || ! Cache::has(CatalogCache::BACKGROUNDS_PUBLIC)
        ) {
            return null;
        }

        return $this->buildPayload();
    }

    public function __invoke(Request $request): JsonResponse
    {
        return $this->jsonWithHttpCache($request, $this->buildPayload());
    }
}

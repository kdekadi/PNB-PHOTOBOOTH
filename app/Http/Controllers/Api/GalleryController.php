<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use App\Support\ImageThumbnail;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class GalleryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $perPage = min(max($request->integer('per_page', 12), 1), 36);
        $page = max($request->integer('page', 1), 1);
        $frameId = $request->filled('frame_id') ? $request->integer('frame_id') : null;
        $backgroundId = $request->filled('background_id') ? $request->integer('background_id') : null;

        $version = CatalogCache::galleryVersion();
        $cacheKey = CatalogCache::galleryIndexKey($version, $page, $perPage, $frameId, $backgroundId);

        /** @var array{current_page: int, per_page: int, total: int, last_page: int, items: array<int, array<string, mixed>>} $cached */
        $cached = CatalogCache::rememberValue($cacheKey, function () use ($perPage, $page, $frameId, $backgroundId): array {
            $query = DB::table('photo_results')
                ->leftJoin('frames', 'photo_results.id_frames', '=', 'frames.id_frames')
                ->leftJoin('backgrounds', 'photo_results.id_backgrounds', '=', 'backgrounds.id_backgrounds')
                ->where('photo_results.is_gallery_public', true)
                ->whereNotNull('photo_results.storage_path')
                ->where(function ($q): void {
                    $q->whereNull('photo_results.expires_at')
                        ->orWhere('photo_results.expires_at', '>', now());
                })
                ->select(
                    'photo_results.id_photo_results',
                    'photo_results.created_at',
                    'frames.id_frames',
                    'frames.name as frame_name',
                    'backgrounds.id_backgrounds',
                    'backgrounds.name as background_name'
                )
                ->orderByDesc('photo_results.created_at');

            if ($frameId !== null) {
                $query->where('photo_results.id_frames', $frameId);
            }

            if ($backgroundId !== null) {
                $query->where('photo_results.id_backgrounds', $backgroundId);
            }

            $paginator = $query->paginate($perPage, ['*'], 'page', $page);

            $items = $paginator->getCollection()->map(function (object $item): array {
                return [
                    'id'              => $item->id_photo_results,
                    'created_at'      => $item->created_at,
                    'frame_id'        => $item->id_frames,
                    'frame_name'      => $item->frame_name,
                    'background_id'   => $item->id_backgrounds,
                    'background_name' => $item->background_name,
                ];
            })->values()->all();

            return [
                'current_page' => $paginator->currentPage(),
                'per_page'     => $paginator->perPage(),
                'total'        => $paginator->total(),
                'last_page'    => $paginator->lastPage(),
                'items'        => $items,
            ];
        });

        $data = array_map(function (array $item): array {
            $id = $item['id'];

            return [
                ...$item,
                'image_url' => url("/api/gallery/{$id}/image"),
                'thumb_url' => url("/api/gallery/{$id}/image?thumb=1"),
            ];
        }, $cached['items']);

        $payload = [
            'current_page' => $cached['current_page'],
            'data'         => $data,
            'last_page'    => $cached['last_page'],
            'per_page'     => $cached['per_page'],
            'total'        => $cached['total'],
        ];

        $etag = '"' . md5($version . '|' . json_encode($payload)) . '"';
        $response = response()->json($payload)
            ->setPublic()
            ->setMaxAge(30)
            ->setEtag($etag);
        $response->headers->addCacheControlDirective('stale-while-revalidate', '120');

        if ($response->isNotModified($request)) {
            return $response;
        }

        return $response;
    }

    public function image(Request $request, int $id): Response
    {
        $version = CatalogCache::galleryVersion();
        $cacheKey = CatalogCache::galleryImageKey($version, $id);

        /** @var array{storage_path: string, expires_at: ?string}|null $meta */
        $meta = CatalogCache::rememberValue($cacheKey, function () use ($id): ?array {
            $photo = DB::table('photo_results')
                ->where('id_photo_results', $id)
                ->where('is_gallery_public', true)
                ->whereNotNull('storage_path')
                ->where(function ($q): void {
                    $q->whereNull('photo_results.expires_at')
                        ->orWhere('photo_results.expires_at', '>', now());
                })
                ->first(['storage_path', 'expires_at']);

            if (! $photo) {
                return null;
            }

            return [
                'storage_path' => (string) $photo->storage_path,
                'expires_at'   => $photo->expires_at ? (string) $photo->expires_at : null,
            ];
        });

        if (! $meta || ($meta['expires_at'] && Carbon::parse($meta['expires_at'])->isPast())) {
            return response()->json(['message' => 'Foto galeri tidak ditemukan.'], 404);
        }

        $storagePath = $meta['storage_path'];
        $disk = Storage::disk('local');

        if (! $disk->exists($storagePath)) {
            return response()->json(['message' => 'Foto galeri tidak ditemukan.'], 404);
        }

        $targetPath = $storagePath;
        if ($request->boolean('thumb')) {
            $thumbPath = ImageThumbnail::ensure('local', $storagePath, 480, 80);
            if ($thumbPath !== null) {
                $targetPath = $thumbPath;
            }
        }

        $fullPath = $disk->path($targetPath);
        if (is_file($fullPath) && is_readable($fullPath)) {
            $etag = '"' . md5($targetPath . '|' . filemtime($fullPath) . '|' . filesize($fullPath)) . '"';
            $response = response()->file($fullPath);
        } else {
            $etag = '"' . md5($targetPath . '|' . $disk->lastModified($targetPath) . '|' . $disk->size($targetPath)) . '"';
            $response = $disk->response($targetPath);
        }

        $response->setPublic();
        $response->setMaxAge(86400);
        $response->setSharedMaxAge(86400);
        $response->headers->addCacheControlDirective('stale-while-revalidate', '604800');
        $response->setEtag($etag);

        $response->isNotModified($request);

        return $response;
    }
}

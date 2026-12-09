<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min(max($request->integer('per_page', 12), 1), 36);

        $query = DB::table('photo_results')
            ->leftJoin('frames', 'photo_results.id_frames', '=', 'frames.id_frames')
            ->leftJoin('backgrounds', 'photo_results.id_backgrounds', '=', 'backgrounds.id_backgrounds')
            ->where('photo_results.is_gallery_public', true)
            ->whereNotNull('photo_results.storage_path')
            ->where(function ($q) {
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

        if ($request->filled('frame_id')) {
            $query->where('photo_results.id_frames', $request->integer('frame_id'));
        }

        if ($request->filled('background_id')) {
            $query->where('photo_results.id_backgrounds', $request->integer('background_id'));
        }

        $paginator = $query->paginate($perPage);

        $paginator->getCollection()->transform(function ($item) {
            return [
                'id'              => $item->id_photo_results,
                'created_at'      => $item->created_at,
                'frame_id'        => $item->id_frames,
                'frame_name'      => $item->frame_name,
                'background_id'   => $item->id_backgrounds,
                'background_name' => $item->background_name,
                'image_url'       => url("/api/gallery/{$item->id_photo_results}/image"),
            ];
        });

        return response()->json($paginator);
    }

    public function image(int $id)
    {
        $photo = DB::table('photo_results')
            ->where('id_photo_results', $id)
            ->where('is_gallery_public', true)
            ->whereNotNull('storage_path')
            ->where(function ($q) {
                $q->whereNull('photo_results.expires_at')
                  ->orWhere('photo_results.expires_at', '>', now());
            })
            ->first(['storage_path']);

        if (! $photo || ! Storage::disk('local')->exists($photo->storage_path)) {
            return response()->json(['message' => 'Foto galeri tidak ditemukan.'], 404);
        }

        return Storage::disk('local')->response($photo->storage_path);
    }
}
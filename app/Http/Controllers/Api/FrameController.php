<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ManagesCatalogAssets;
use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FrameController extends Controller
{
    use ManagesCatalogAssets;

    private const ALLOWED_LAYOUTS = ['single', 'strip_2', 'strip_3', 'grid_2x2', 'grid_3x2', 'grid_4x2'];

    // GET /api/frames?search=&category= (Publik: hanya is_active = true)
    public function index(Request $request)
    {
        $rows = CatalogCache::rememberRows(CatalogCache::FRAMES_PUBLIC, function () {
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

        $filtered = $this->filterCatalogRows($rows, $request);

        return $this->jsonWithHttpCache($request, [
            'data' => $this->withImageUrlCollection($filtered),
        ]);
    }

    // GET /api/frames/{id} (Publik: hanya jika is_active = true)
    public function showPublic(string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $frame = DB::table('frames')
            ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->where('frames.id_frames', $id)
            ->where('frames.is_active', true)
            ->select(
                'frames.id_frames',
                'frames.name',
                'frames.storage_path',
                'frames.layout',
                'frames.id_categories',
                'categories.name as category_name'
            )
            ->first();

        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan'], 404);
        }

        return response()->json(['data' => $this->withImageUrl($frame)]);
    }

    // GET /api/admin/frames?search=&category= (Admin: semua data aktif & nonaktif)
    public function indexAdmin(Request $request)
    {
        $rows = CatalogCache::rememberRows(CatalogCache::FRAMES_ADMIN, function () {
            return DB::table('frames')
                ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
                ->select(
                    'frames.*',
                    'categories.name as category_name'
                )
                ->orderBy('frames.id_frames')
                ->get();
        });

        $filtered = $this->filterCatalogRows($rows, $request);

        return $this->jsonWithHttpCache($request, [
            'data' => $this->withImageUrlCollection($filtered),
        ]);
    }

    // GET /api/admin/frames/{id} (Admin: bisa melihat data aktif maupun nonaktif)
    public function showAdmin(string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $frame = DB::table('frames')
            ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->where('frames.id_frames', $id)
            ->select(
                'frames.*',
                'categories.name as category_name'
            )
            ->first();

        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan'], 404);
        }

        return response()->json(['data' => $this->withImageUrl($frame)]);
    }

    // POST /api/admin/frames
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_categories' => ['nullable', Rule::exists('categories', 'id_categories')->where('type', 'frame')],
            'name'          => ['required', 'string', 'max:120'],
            'image'         => ['required_without:storage_path', 'nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:10240'],
            'storage_path'  => ['required_without:image', 'nullable', 'string', 'max:255'],
            'layout'        => ['nullable', 'string', Rule::in(self::ALLOWED_LAYOUTS)],
            'is_active'     => ['sometimes', 'boolean'],
        ]);

        $cleanName = $this->normalizeName($data['name']);

        if ($this->isDuplicateName('frames', 'id_frames', $cleanName)) {
            return response()->json([
                'message' => 'Nama frame sudah digunakan.',
                'errors'  => [
                    'name' => ['Nama frame tidak boleh sama dengan yang sudah ada.'],
                ],
            ], 422);
        }

        $storedFilePath = $request->hasFile('image')
            ? $request->file('image')->store('frames', 'public')
            : null;
        $storagePath = $storedFilePath ?? trim((string) $data['storage_path']);

        try {
            $now = now();
            $id = DB::table('frames')->insertGetId([
                'id_users'      => $request->user()->id_users,
                'id_categories' => $data['id_categories'] ?? null,
                'name'          => $cleanName,
                'storage_path'  => $storagePath,
                'layout'        => $data['layout'] ?? 'single',
                'is_active'     => $request->boolean('is_active', true),
                'created_at'    => $now,
                'updated_at'    => $now,
            ], 'id_frames');
        } catch (\Throwable $e) {
            $this->deletePublicFileIfLocal($storedFilePath);
            throw $e;
        }

        $frame = DB::table('frames')
            ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->where('frames.id_frames', $id)
            ->select('frames.*', 'categories.name as category_name')
            ->first();

        CatalogCache::forgetFrames();

        return response()->json([
            'message' => 'Frame dibuat',
            'data'    => $this->withImageUrl($frame),
        ], 201);
    }

    // PUT/PATCH /api/admin/frames/{id}
    public function update(Request $request, string $id)
    {
        abort_unless(ctype_digit($id), 404);
        $frameId = (int) $id;

        $frame = DB::table('frames')->where('id_frames', $frameId)->first();
        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan'], 404);
        }

        if ((int) $frame->id_users !== (int) $request->user()->id_users) {
            return response()->json([
                'message' => 'Tidak diizinkan mengubah frame milik admin lain',
            ], 403);
        }

        $data = $request->validate([
            'id_categories' => ['sometimes', 'nullable', Rule::exists('categories', 'id_categories')->where('type', 'frame')],
            'name'          => ['sometimes', 'string', 'max:120'],
            'image'         => ['sometimes', 'nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:10240'],
            'storage_path'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'layout'        => ['sometimes', 'nullable', 'string', Rule::in(self::ALLOWED_LAYOUTS)],
            'is_active'     => ['sometimes', 'boolean'],
        ]);

        $updateData = [];

        if (array_key_exists('name', $data)) {
            $cleanName = $this->normalizeName($data['name']);

            if ($this->isDuplicateName('frames', 'id_frames', $cleanName, $frameId)) {
                return response()->json([
                    'message' => 'Nama frame sudah digunakan.',
                    'errors'  => [
                        'name' => ['Nama frame tidak boleh sama dengan yang sudah ada.'],
                    ],
                ], 422);
            }

            $updateData['name'] = $cleanName;
        }

        if (array_key_exists('id_categories', $data)) {
            $updateData['id_categories'] = $data['id_categories'] ?: null;
        }

        if (array_key_exists('layout', $data)) {
            $updateData['layout'] = $data['layout'] ?: 'single';
        }

        if (array_key_exists('is_active', $data)) {
            $updateData['is_active'] = $request->boolean('is_active');
        }

        $newFilePath = null;
        if ($request->hasFile('image')) {
            $newFilePath = $request->file('image')->store('frames', 'public');
            $updateData['storage_path'] = $newFilePath;
        } elseif (array_key_exists('storage_path', $data) && $data['storage_path'] !== null && trim($data['storage_path']) !== '') {
            $updateData['storage_path'] = trim($data['storage_path']);
        }

        $updateData['updated_at'] = now();

        try {
            DB::table('frames')->where('id_frames', $frameId)->update($updateData);
        } catch (\Throwable $e) {
            $this->deletePublicFileIfLocal($newFilePath);
            throw $e;
        }

        if ($newFilePath !== null && $frame->storage_path !== $newFilePath) {
            $this->deletePublicFileIfLocal($frame->storage_path);
        }

        $updated = DB::table('frames')
            ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->where('frames.id_frames', $frameId)
            ->select('frames.*', 'categories.name as category_name')
            ->first();

        CatalogCache::forgetFrames();

        return response()->json([
            'message' => 'Frame diubah',
            'data'    => $this->withImageUrl($updated),
        ]);
    }

    // DELETE /api/admin/frames/{id}
    public function destroy(Request $request, string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $frame = DB::table('frames')->where('id_frames', $id)->first();
        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan'], 404);
        }

        if ((int) $frame->id_users !== (int) $request->user()->id_users) {
            return response()->json([
                'message' => 'Tidak diizinkan menghapus frame milik admin lain',
            ], 403);
        }

        $used = DB::table('photo_results')->where('id_frames', $id)->count();
        if ($used > 0) {
            return response()->json([
                'message' => "Frame masih dipakai di $used hasil foto, tidak bisa dihapus",
            ], 409);
        }

        DB::table('frames')->where('id_frames', $id)->delete();
        $this->deletePublicFileIfLocal($frame->storage_path);
        CatalogCache::forgetFrames();

        return response()->json(['message' => 'Frame dihapus']);
    }
}

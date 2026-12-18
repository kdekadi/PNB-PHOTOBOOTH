<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ManagesCatalogAssets;
use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BackgroundController extends Controller
{
    use ManagesCatalogAssets;

    // GET /api/backgrounds?search=&category= (Publik: hanya is_active = true)
    public function index(Request $request)
    {
        $rows = CatalogCache::rememberRows(CatalogCache::BACKGROUNDS_PUBLIC, function () {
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

        $filtered = $this->filterCatalogRows($rows, $request);

        return $this->jsonWithHttpCache($request, [
            'data' => $this->withImageUrlCollection($filtered),
        ]);
    }

    // GET /api/backgrounds/{id} (Publik: hanya jika is_active = true)
    public function show(string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $background = DB::table('backgrounds')
            ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->where('backgrounds.id_backgrounds', $id)
            ->where('backgrounds.is_active', true)
            ->select(
                'backgrounds.id_backgrounds',
                'backgrounds.name',
                'backgrounds.storage_path',
                'backgrounds.id_categories',
                'categories.name as category_name'
            )
            ->first();

        if (! $background) {
            return response()->json(['message' => 'Background tidak ditemukan'], 404);
        }

        return response()->json(['data' => $this->withImageUrl($background)]);
    }

    // GET /api/admin/backgrounds?search=&category= (Admin: semua data aktif & nonaktif)
    public function indexAdmin(Request $request)
    {
        $rows = CatalogCache::rememberRows(CatalogCache::BACKGROUNDS_ADMIN, function () {
            return DB::table('backgrounds')
                ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
                ->select(
                    'backgrounds.*',
                    'categories.name as category_name'
                )
                ->orderBy('backgrounds.id_backgrounds')
                ->get();
        });

        $filtered = $this->filterCatalogRows($rows, $request);

        return $this->jsonWithHttpCache($request, [
            'data' => $this->withImageUrlCollection($filtered),
        ]);
    }

    // GET /api/admin/backgrounds/{id} (Admin: bisa melihat data aktif maupun nonaktif)
    public function showAdmin(string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $background = DB::table('backgrounds')
            ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->where('backgrounds.id_backgrounds', $id)
            ->select(
                'backgrounds.*',
                'categories.name as category_name'
            )
            ->first();

        if (! $background) {
            return response()->json(['message' => 'Background tidak ditemukan'], 404);
        }

        return response()->json(['data' => $this->withImageUrl($background)]);
    }

    // POST /api/admin/backgrounds (pengunggah dicatat dari token admin, bukan dari body)
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_categories' => ['nullable', Rule::exists('categories', 'id_categories')->where('type', 'background')],
            'name'          => ['required', 'string', 'max:100'],
            'image'         => ['required_without:storage_path', 'nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:10240'],
            'storage_path'  => ['required_without:image', 'nullable', 'string', 'max:255'],
            'is_active'     => ['sometimes', 'boolean'],
        ]);

        $cleanName = $this->normalizeName($data['name']);

        if ($this->isDuplicateName('backgrounds', 'id_backgrounds', $cleanName)) {
            return response()->json([
                'message' => 'Nama background sudah digunakan.',
                'errors'  => [
                    'name' => ['Nama background tidak boleh sama dengan yang sudah ada.'],
                ],
            ], 422);
        }

        $storedFilePath = $request->hasFile('image')
            ? $request->file('image')->store('backgrounds', 'public')
            : null;
        $storagePath = $storedFilePath ?? trim((string) $data['storage_path']);

        try {
            $now = now();
            $id = DB::table('backgrounds')->insertGetId([
                'id_users'      => $request->user()->id_users,
                'id_categories' => $data['id_categories'] ?? null,
                'name'          => $cleanName,
                'storage_path'  => $storagePath,
                'is_active'     => $request->boolean('is_active', true),
                'created_at'    => $now,
                'updated_at'    => $now,
            ], 'id_backgrounds');
        } catch (\Throwable $e) {
            $this->deletePublicFileIfLocal($storedFilePath);
            throw $e;
        }

        $background = DB::table('backgrounds')
            ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->where('backgrounds.id_backgrounds', $id)
            ->select('backgrounds.*', 'categories.name as category_name')
            ->first();

        CatalogCache::forgetBackgrounds();

        return response()->json([
            'message' => 'Background dibuat',
            'data'    => $this->withImageUrl($background),
        ], 201);
    }

    // PUT/PATCH /api/admin/backgrounds/{id}
    public function update(Request $request, string $id)
    {
        abort_unless(ctype_digit($id), 404);
        $backgroundId = (int) $id;

        $background = DB::table('backgrounds')->where('id_backgrounds', $backgroundId)->first();
        if (! $background) {
            return response()->json(['message' => 'Background tidak ditemukan'], 404);
        }

        if ((int) $background->id_users !== (int) $request->user()->id_users) {
            return response()->json([
                'message' => 'Tidak diizinkan mengubah background milik admin lain',
            ], 403);
        }

        $data = $request->validate([
            'id_categories' => ['sometimes', 'nullable', Rule::exists('categories', 'id_categories')->where('type', 'background')],
            'name'          => ['sometimes', 'string', 'max:100'],
            'image'         => ['sometimes', 'nullable', 'file', 'image', 'mimes:png,jpg,jpeg,webp', 'max:10240'],
            'storage_path'  => ['sometimes', 'nullable', 'string', 'max:255'],
            'is_active'     => ['sometimes', 'boolean'],
        ]);

        $updateData = [];

        if (array_key_exists('name', $data)) {
            $cleanName = $this->normalizeName($data['name']);

            if ($this->isDuplicateName('backgrounds', 'id_backgrounds', $cleanName, $backgroundId)) {
                return response()->json([
                    'message' => 'Nama background sudah digunakan.',
                    'errors'  => [
                        'name' => ['Nama background tidak boleh sama dengan yang sudah ada.'],
                    ],
                ], 422);
            }

            $updateData['name'] = $cleanName;
        }

        if (array_key_exists('id_categories', $data)) {
            $updateData['id_categories'] = $data['id_categories'] ?: null;
        }

        if (array_key_exists('is_active', $data)) {
            $updateData['is_active'] = $request->boolean('is_active');
        }

        $newFilePath = null;
        if ($request->hasFile('image')) {
            $newFilePath = $request->file('image')->store('backgrounds', 'public');
            $updateData['storage_path'] = $newFilePath;
        } elseif (array_key_exists('storage_path', $data) && $data['storage_path'] !== null && trim($data['storage_path']) !== '') {
            $updateData['storage_path'] = trim($data['storage_path']);
        }

        $updateData['updated_at'] = now();

        try {
            DB::table('backgrounds')->where('id_backgrounds', $backgroundId)->update($updateData);
        } catch (\Throwable $e) {
            $this->deletePublicFileIfLocal($newFilePath);
            throw $e;
        }

        if ($newFilePath !== null && $background->storage_path !== $newFilePath) {
            $this->deletePublicFileIfLocal($background->storage_path);
        }

        $updated = DB::table('backgrounds')
            ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->where('backgrounds.id_backgrounds', $backgroundId)
            ->select('backgrounds.*', 'categories.name as category_name')
            ->first();

        CatalogCache::forgetBackgrounds();

        return response()->json([
            'message' => 'Background diubah',
            'data'    => $this->withImageUrl($updated),
        ]);
    }

    // DELETE /api/admin/backgrounds/{id}
    public function destroy(Request $request, string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $background = DB::table('backgrounds')->where('id_backgrounds', $id)->first();
        if (! $background) {
            return response()->json(['message' => 'Background tidak ditemukan'], 404);
        }

        if ((int) $background->id_users !== (int) $request->user()->id_users) {
            return response()->json([
                'message' => 'Tidak diizinkan menghapus background milik admin lain',
            ], 403);
        }

        $used = DB::table('photo_results')->where('id_backgrounds', $id)->count();
        if ($used > 0) {
            return response()->json([
                'message' => "Background masih dipakai di $used hasil foto, tidak bisa dihapus",
            ], 409);
        }

        DB::table('backgrounds')->where('id_backgrounds', $id)->delete();
        $this->deletePublicFileIfLocal($background->storage_path);
        CatalogCache::forgetBackgrounds();

        return response()->json(['message' => 'Background dihapus']);
    }

    // GET /api/admin/backgrounds/popular
    public function popular(Request $request)
    {
        $backgrounds = CatalogCache::rememberRows(CatalogCache::BACKGROUNDS_POPULAR, function () {
            return DB::table('backgrounds')
                ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
                ->leftJoin('photo_results', 'backgrounds.id_backgrounds', '=', 'photo_results.id_backgrounds')
                ->where('backgrounds.is_active', true)
                ->select(
                    'backgrounds.id_backgrounds',
                    'backgrounds.name',
                    'categories.name as category_name',
                    DB::raw('COUNT(photo_results.id_photo_results) as total_used')
                )
                ->groupBy('backgrounds.id_backgrounds', 'backgrounds.name', 'categories.name')
                ->orderByDesc('total_used')
                ->limit(5)
                ->get();
        });

        return $this->jsonWithHttpCache($request, ['data' => $backgrounds], ! $request->is('api/admin/*'));
    }
}

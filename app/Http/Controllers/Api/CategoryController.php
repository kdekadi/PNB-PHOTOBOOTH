<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    private function normalizeName(string $name): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($name));
        return $collapsed ?? trim($name);
    }

    private function isDuplicateName(string $name, string $type, ?int $ignoreId = null): bool
    {
        $lowerName = mb_strtolower($this->normalizeName($name), 'UTF-8');

        $query = DB::table('categories')
            ->where('type', $type)
            ->whereRaw('LOWER(name) = ?', [$lowerName]);

        if ($ignoreId !== null) {
            $query->where('id_categories', '!=', $ignoreId);
        }

        return $query->exists();
    }

    // Publik: daftar kategori (opsional filter ?type=frame|background)
    public function index(Request $request)
    {
        $rows = CatalogCache::rememberRows(CatalogCache::CATEGORIES_ALL, function () {
            return DB::table('categories')
                ->select('id_categories', 'name', 'type')
                ->orderBy('name')
                ->get();
        });

        if ($request->filled('type')) {
            $type = (string) $request->input('type');
            $rows = $rows->filter(fn ($item) => (string) ($item->type ?? '') === $type);
        }

        if ($request->filled('search')) {
            $term = mb_strtolower((string) $request->input('search'), 'UTF-8');
            $rows = $rows->filter(fn ($item) => str_contains(mb_strtolower((string) ($item->name ?? ''), 'UTF-8'), $term));
        }

        $payload = [
            'data' => $rows->values(),
        ];

        $response = response()->json($payload);
        $etag = '"' . md5((string) json_encode($payload)) . '"';
        $response->setEtag($etag);

        if ($request->is('api/admin/*')) {
            $response->setPrivate()->setMaxAge(15);
        } else {
            $response->setPublic()->setMaxAge(60);
            $response->headers->addCacheControlDirective('stale-while-revalidate', '300');
        }

        if ($response->isNotModified($request)) {
            return $response;
        }

        return $response;
    }

    // Admin: detail kategori
    public function show(string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $cat = DB::table('categories')
            ->where('id_categories', (int) $id)
            ->select('id_categories', 'name', 'type')
            ->first();

        if (! $cat) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $cat]);
    }

    // Admin: tambah kategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'string', Rule::in(['frame', 'background'])],
        ]);

        $cleanName = $this->normalizeName($validated['name']);

        if ($this->isDuplicateName($cleanName, $validated['type'])) {
            return response()->json([
                'message' => 'Nama kategori sudah digunakan untuk tipe ini.',
                'errors'  => [
                    'name' => ['Nama kategori tidak boleh sama dengan yang sudah ada.'],
                ],
            ], 422);
        }

        $id = DB::table('categories')->insertGetId([
            'name' => $cleanName,
            'type' => $validated['type'],
        ], 'id_categories');

        CatalogCache::forgetCategories();

        return response()->json([
            'message' => 'Kategori dibuat',
            'data'    => DB::table('categories')->where('id_categories', $id)->first(),
        ], 201);
    }

    // Admin: ubah kategori
    public function update(Request $request, string $id)
    {
        abort_unless(ctype_digit($id), 404);
        $catId = (int) $id;

        $cat = DB::table('categories')->where('id_categories', $catId)->first();
        if (! $cat) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:100'],
            'type' => ['sometimes', 'string', Rule::in(['frame', 'background'])],
        ]);

        if (isset($validated['type']) && $validated['type'] !== $cat->type) {
            $inUse = DB::table('frames')->where('id_categories', $catId)->exists()
                || DB::table('backgrounds')->where('id_categories', $catId)->exists();

            if ($inUse) {
                return response()->json([
                    'message' => 'Tipe kategori tidak dapat diubah karena masih digunakan data.',
                ], 409);
            }
        }

        $targetType = $validated['type'] ?? $cat->type;
        $targetName = array_key_exists('name', $validated)
            ? $this->normalizeName($validated['name'])
            : $cat->name;

        // Cek duplikat hanya dalam targetType yang sama (nama sama di tipe berbeda tetap boleh)
        if ($this->isDuplicateName($targetName, $targetType, $catId)) {
            return response()->json([
                'message' => 'Nama kategori sudah digunakan untuk tipe ini.',
                'errors'  => [
                    'name' => ['Nama kategori tidak boleh sama pada tipe yang sama.'],
                ],
            ], 422);
        }

        $updateData = [];
        if (array_key_exists('name', $validated)) {
            $updateData['name'] = $targetName;
        }
        if (array_key_exists('type', $validated)) {
            $updateData['type'] = $validated['type'];
        }

        if ($updateData !== []) {
            DB::table('categories')->where('id_categories', $catId)->update($updateData);
            CatalogCache::forgetCategories();
        }

        return response()->json([
            'message' => 'Kategori diperbarui',
            'data'    => DB::table('categories')->where('id_categories', $catId)->first(),
        ]);
    }

    // Admin: hapus kategori jika belum dipakai
    public function destroy(string $id)
    {
        abort_unless(ctype_digit($id), 404);
        $catId = (int) $id;

        $cat = DB::table('categories')->where('id_categories', $catId)->first();
        if (! $cat) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        $frameCount = DB::table('frames')->where('id_categories', $catId)->count();
        $bgCount = DB::table('backgrounds')->where('id_categories', $catId)->count();
        $totalUsed = $frameCount + $bgCount;

        if ($totalUsed > 0) {
            return response()->json([
                'message' => "Kategori masih dipakai oleh {$totalUsed} frame/background.",
            ], 409);
        }

        DB::table('categories')->where('id_categories', $catId)->delete();
        CatalogCache::forgetCategories();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
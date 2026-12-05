<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackgroundController extends Controller
{

    // Helper kecil di dalam BackgroundController untuk menormalkan nama & cek duplikat
    private function normalizeName(string $name): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($name));
        return $collapsed ?? trim($name);
    }

    private function isDuplicateName(string $name, ?int $ignoreId = null): bool
    {
        $lowerName = mb_strtolower($this->normalizeName($name), 'UTF-8');

        $query = DB::table('backgrounds')
            ->whereRaw('LOWER(name) = ?', [$lowerName]);

        if ($ignoreId !== null) {
            $query->where('id_backgrounds', '!=', $ignoreId);
        }

        return $query->exists();
    }
    // GET /api/backgrounds?search=&category= (Publik: hanya is_active = true)
    public function index(Request $request)
    {
        $query = DB::table('backgrounds')
            ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->where('backgrounds.is_active', true)
            ->select(
                'backgrounds.id_backgrounds',
                'backgrounds.name',
                'backgrounds.storage_path',
                'backgrounds.id_categories',
                'categories.name as category_name'
            );

        if ($request->filled('search')) {
            $query->where('backgrounds.name', 'ILIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('backgrounds.id_categories', $request->category);
        }

        return response()->json([
            'data' => $query->orderBy('backgrounds.id_backgrounds')->get(),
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

        return response()->json(['data' => $background]);
    }

    // GET /api/admin/backgrounds?search=&category= (Admin: semua data aktif & nonaktif)
    public function indexAdmin(Request $request)
    {
        $query = DB::table('backgrounds')
            ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
            ->select(
                'backgrounds.*',
                'categories.name as category_name'
            );

        if ($request->filled('search')) {
            $query->where('backgrounds.name', 'ILIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('backgrounds.id_categories', $request->category);
        }

        return response()->json([
            'data' => $query->orderBy('backgrounds.id_backgrounds')->get(),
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

        return response()->json(['data' => $background]);
    }

    // POST /api/admin/backgrounds (pengunggah dicatat dari token admin, bukan dari body)
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_categories' => 'nullable|exists:categories,id_categories',
            'name'          => 'required|string|max:100',
            'storage_path'  => 'required|string|max:255',
            'is_active'     => 'boolean',
        ]);

        $cleanName = $this->normalizeName($data['name']);

        if ($this->isDuplicateName($cleanName)) {
            return response()->json([
                'message' => 'Nama background sudah digunakan.',
                'errors'  => [
                    'name' => ['Nama background tidak boleh sama dengan yang sudah ada.'],
                ],
            ], 422);
        }

        $now = now();
        $id = DB::table('backgrounds')->insertGetId([
            'id_users'      => $request->user()->id_users,
            'id_categories' => $data['id_categories'] ?? null,
            'name'          => $data['name'],
            'storage_path'  => $data['storage_path'],
            'is_active'     => $data['is_active'] ?? true,
            'created_at'    => $now,
            'updated_at'    => $now,
        ], 'id_backgrounds');

        $background = DB::table('backgrounds')->where('id_backgrounds', $id)->first();

        return response()->json([
            'message' => 'Background dibuat',
            'data'    => $background,
        ], 201);
    }

    // PUT/PATCH /api/admin/backgrounds/{id}
    public function update(Request $request, string $id)
    {
        abort_unless(ctype_digit($id), 404);

        $background = DB::table('backgrounds')->where('id_backgrounds', $id)->first();
        if (! $background) {
            return response()->json(['message' => 'Background tidak ditemukan'], 404);
        }

        if ((int) $background->id_users !== (int) $request->user()->id_users) {
            return response()->json([
                'message' => 'Tidak diizinkan mengubah background milik admin lain',
            ], 403);
        }

        $data = $request->validate([
            'id_categories' => 'sometimes|nullable|exists:categories,id_categories',
            'name'          => 'sometimes|string|max:100',
            'storage_path'  => 'sometimes|string|max:255',
            'is_active'     => 'sometimes|boolean',
        ]);

        if (array_key_exists('name', $data)) {
            $cleanName = $this->normalizeName($data['name']);

            if ($this->isDuplicateName($cleanName, (int) $id)) {
                return response()->json([
                    'message' => 'Nama background sudah digunakan.',
                    'errors'  => [
                        'name' => ['Nama background tidak boleh sama dengan yang sudah ada.'],
                    ],
                ], 422);
            }

            $data['name'] = $cleanName;
        }

        $data['updated_at'] = now();

        DB::table('backgrounds')->where('id_backgrounds', $id)->update($data);

        $updated = DB::table('backgrounds')->where('id_backgrounds', $id)->first();

        return response()->json([
            'message' => 'Background diubah',
            'data'    => $updated,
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

        return response()->json(['message' => 'Background dihapus']);
    }

    // GET /api/admin/backgrounds/popular
    public function popular()
    {
        $backgrounds = DB::table('backgrounds')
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

        return response()->json(['data' => $backgrounds]);
    }
}
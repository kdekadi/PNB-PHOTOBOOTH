<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Publik: daftar kategori (opsional filter ?type=frame|background)
    public function index(Request $request)
    {
        $query = DB::table('categories')
            ->select('id_categories', 'name', 'type');

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        return response()->json([
            'data' => $query->orderBy('name')->get(),
        ]);
    }

    // Admin: tambah kategori
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->where(
                    fn ($q) => $q->where('type', $request->input('type'))
                ),
            ],
            'type' => ['required', 'string', Rule::in(['frame', 'background'])],
        ]);

        $id = DB::table('categories')->insertGetId($validated, 'id_categories');

        return response()->json([
            'data' => DB::table('categories')->where('id_categories', $id)->first(),
        ], 201);
    }

    // Admin: ubah kategori
    public function update(Request $request, int $id)
    {
        $cat = DB::table('categories')->where('id_categories', $id)->first();
        if (! $cat) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        $typeForRule = $request->input('type', $cat->type);

        $validated = $request->validate([
            'name' => [
                'sometimes',
                'string',
                'max:100',
                Rule::unique('categories')
                    ->ignore($id, 'id_categories')
                    ->where(fn ($q) => $q->where('type', $typeForRule)),
            ],
            'type' => ['sometimes', 'string', Rule::in(['frame', 'background'])],
        ]);

        if (isset($validated['type']) && $validated['type'] !== $cat->type) {
            $inUse = DB::table('frames')->where('id_categories', $id)->exists()
                || DB::table('backgrounds')->where('id_categories', $id)->exists();

            if ($inUse) {
                return response()->json([
                    'message' => 'Tipe kategori tidak dapat diubah karena masih digunakan data.',
                ], 409);
            }
        }

        DB::table('categories')->where('id_categories', $id)->update($validated);

        return response()->json([
            'data' => DB::table('categories')->where('id_categories', $id)->first(),
        ]);
    }

    // Admin: hapus kategori jika belum dipakai
    public function destroy(int $id)
    {
        $cat = DB::table('categories')->where('id_categories', $id)->first();
        if (! $cat) {
            return response()->json(['message' => 'Kategori tidak ditemukan.'], 404);
        }

        $frameCount = DB::table('frames')->where('id_categories', $id)->count();
        $bgCount = DB::table('backgrounds')->where('id_categories', $id)->count();
        $totalUsed = $frameCount + $bgCount;

        if ($totalUsed > 0) {
            return response()->json([
                'message' => "Kategori masih dipakai oleh {$totalUsed} frame/background.",
            ], 409);
        }

        DB::table('categories')->where('id_categories', $id)->delete();

        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
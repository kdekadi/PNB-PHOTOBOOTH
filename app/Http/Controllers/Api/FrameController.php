<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class FrameController extends Controller
{
    private const ALLOWED_LAYOUTS = ['single', 'strip_2', 'strip_3', 'grid_2x2', 'polaroid'];
    private function normalizeName(string $name): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($name));
        return $collapsed ?? trim($name);
    }

    private function isDuplicateName(string $name, ?int $ignoreId = null): bool
    {
        $lowerName = mb_strtolower($this->normalizeName($name), 'UTF-8');

        $query = DB::table('frames')
            ->whereRaw('LOWER(name) = ?', [$lowerName]);

        if ($ignoreId !== null) {
            $query->where('id_frames', '!=', $ignoreId);
        }

        return $query->exists();
    }

    // GET /api/frames?search=&category= (Publik: hanya is_active = true)
    public function index(Request $request)
    {
        $query = DB::table('frames')
            ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->where('frames.is_active', true)
            ->select(
                'frames.id_frames',
                'frames.name',
                'frames.storage_path',
                'frames.layout',
                'frames.id_categories',
                'categories.name as category_name'
            );

        if ($request->filled('search')) {
            $query->where('frames.name', 'ILIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('frames.id_categories', $request->category);
        }

        return response()->json([
            'data' => $query->orderBy('frames.id_frames')->get(),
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

        return response()->json(['data' => $frame]);
    }

    // GET /api/admin/frames?search=&category= (Admin: semua data aktif & nonaktif)
    public function indexAdmin(Request $request)
    {
        $query = DB::table('frames')
            ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
            ->select(
                'frames.*',
                'categories.name as category_name'
            );

        if ($request->filled('search')) {
            $query->where('frames.name', 'ILIKE', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('frames.id_categories', $request->category);
        }

        return response()->json([
            'data' => $query->orderBy('frames.id_frames')->get(),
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

        return response()->json(['data' => $frame]);
    }

    // POST /api/admin/frames
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_categories' => 'nullable|exists:categories,id_categories',
            'name'          => 'required|string|max:120',
            'storage_path'  => 'required|string|max:255',
            'layout'        => ['nullable', 'string', Rule::in(self::ALLOWED_LAYOUTS)], 
            'is_active'     => 'boolean',
        ]);

        $cleanName = $this->normalizeName($data['name']);

        if ($this->isDuplicateName($cleanName)) {
            return response()->json([
                'message' => 'Nama frame sudah digunakan.',
                'errors'  => [
                    'name' => ['Nama frame tidak boleh sama dengan yang sudah ada.'],
                ],
            ], 422);
        }

        $now = now();
        $id = DB::table('frames')->insertGetId([
            'id_users'      => $request->user()->id_users,
            'id_categories' => $data['id_categories'] ?? null,
            'name'          => $cleanName,
            'storage_path'  => $data['storage_path'],
            'layout'        => $data['layout'] ?? 'single',
            'is_active'     => $data['is_active'] ?? true,
            'created_at'    => $now,
            'updated_at'    => $now,
        ], 'id_frames');

        $frame = DB::table('frames')->where('id_frames', $id)->first();

        return response()->json([
            'message' => 'Frame dibuat',
            'data'    => $frame,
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
            'id_categories' => ['sometimes', 'nullable', 'exists:categories,id_categories'],
            'name'          => ['sometimes', 'string', 'max:120'],
            'storage_path'  => ['sometimes', 'string', 'max:255'],
            'layout'        => ['sometimes', 'nullable', 'string', Rule::in(self::ALLOWED_LAYOUTS)],
            'is_active'     => ['sometimes', 'boolean'],
        ]);

        if (array_key_exists('name', $data)) {
            $cleanName = $this->normalizeName($data['name']);
            $lowerName = function_exists('mb_strtolower')
                ? mb_strtolower($cleanName, 'UTF-8')
                : strtolower($cleanName);

            $exists = DB::table('frames')
                ->whereRaw('LOWER(name) = ?', [$lowerName])
                ->where('id_frames', '!=', $frameId)
                ->exists();

            if ($exists) {
                return response()->json([
                    'message' => 'Nama frame sudah digunakan.',
                    'errors'  => [
                        'name' => ['Nama frame tidak boleh sama dengan yang sudah ada.'],
                    ],
                ], 422);
            }

            $data['name'] = $cleanName;
        }

        if ($data !== []) {
            DB::table('frames')->where('id_frames', $frameId)->update($data);
        }

        $updated = DB::table('frames')->where('id_frames', $frameId)->first();

        return response()->json([
            'message' => 'Frame diubah',
            'data'    => $updated,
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

        return response()->json(['message' => 'Frame dihapus']);
    }
}
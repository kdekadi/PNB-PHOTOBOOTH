<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FrameController extends Controller
{
    // Publik: hanya frame aktif
    public function index(Request $request)
    {
        $query = DB::table('frames as f')
            ->leftJoin('categories as c', 'f.id_categories', '=', 'c.id_categories')
            ->where('f.is_active', true)
            ->select(
                'f.id_frames',
                'f.name',
                'f.storage_path',
                'f.layout',
                'f.id_categories',
                'c.name as category_name'
            );

        if ($request->filled('category_id')) {
            $query->where('f.id_categories', $request->integer('category_id'));
        }

        return response()->json([
            'data' => $query->orderByDesc('f.id_frames')->get(),
        ]);
    }

    // Publik: detail hanya jika aktif
    public function showPublic(int $id)
    {
        $frame = DB::table('frames')
            ->where('id_frames', $id)
            ->where('is_active', true)
            ->select('id_frames', 'name', 'storage_path', 'layout', 'id_categories')
            ->first();

        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan.'], 404);
        }

        return response()->json(['data' => $frame]);
    }

    // Admin: semua frame
    public function indexAdmin()
    {
        $rows = DB::table('frames')
            ->orderByDesc('id_frames')
            ->get();

        return response()->json(['data' => $rows]);
    }

    // Admin: tambah frame (id_users selalu dari token)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'storage_path' => ['required', 'string', 'max:500'],
            'layout' => ['nullable', 'string', 'max:100'],
            'id_categories' => ['nullable', 'integer', 'exists:categories,id_categories'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $now = now();
        $id = DB::table('frames')->insertGetId([
            'id_users' => $request->user()->id_users,
            'id_categories' => $validated['id_categories'] ?? null,
            'name' => $validated['name'],
            'storage_path' => $validated['storage_path'],
            'layout' => $validated['layout'] ?? 'single',
            'is_active' => $validated['is_active'] ?? true,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'id_frames');

        return response()->json([
            'data' => DB::table('frames')->where('id_frames', $id)->first(),
        ], 201);
    }

    // Admin: ubah hanya jika milik sendiri
    public function update(Request $request, int $id)
    {
        $frame = DB::table('frames')->where('id_frames', $id)->first();
        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan.'], 404);
        }

        if ((int) $frame->id_users !== (int) $request->user()->id_users) {
            return response()->json(['message' => 'Anda tidak berhak mengubah frame milik admin lain.'], 403);
        }

        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:120'],
            'storage_path' => ['sometimes', 'string', 'max:500'],
            'layout' => ['nullable', 'string', 'max:100'],
            'id_categories' => ['nullable', 'integer', 'exists:categories,id_categories'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['updated_at'] = now();

        DB::table('frames')->where('id_frames', $id)->update($validated);

        return response()->json([
            'data' => DB::table('frames')->where('id_frames', $id)->first(),
        ]);
    }

    // Admin: hapus hanya jika milik sendiri
    public function destroy(Request $request, int $id)
    {
        $frame = DB::table('frames')->where('id_frames', $id)->first();
        if (! $frame) {
            return response()->json(['message' => 'Frame tidak ditemukan.'], 404);
        }

        if ((int) $frame->id_users !== (int) $request->user()->id_users) {
            return response()->json(['message' => 'Anda tidak berhak menghapus frame milik admin lain.'], 403);
        }

        DB::table('frames')->where('id_frames', $id)->delete();

        return response()->json(['message' => 'Frame berhasil dihapus.']);
    }
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PhotoResult;
use App\Support\CatalogCache;
use App\Support\ImageThumbnail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PhotoResultController extends Controller
{
    public function destroy($id): JsonResponse
    {
        $result = PhotoResult::query()
            ->where('id', $id)
            ->orWhere('id_photo_results', $id)
            ->first();

        if (! $result) {
            return response()->json([
                'message' => 'Data hasil foto tidak ditemukan.',
            ], 404);
        }

        // Ambil path file lokal jika tersedia di kolom umum
        $localPath = $result->storage_path
            ?? $result->file_path
            ?? $result->image_path
            ?? null;

        $gdriveFileId = $result->gdrive_file_id ?? null;

        // 1. Hapus file di Google Drive jika ada gdrive_file_id
        if (! empty($gdriveFileId)) {
            try {
                // Sesuaikan dengan service/client Google Drive kamu jika sudah ada
                if (class_exists(\App\Services\GoogleDriveService::class)) {
                    app(\App\Services\GoogleDriveService::class)->deleteFile($gdriveFileId);
                } elseif (Storage::disk('google')->exists($gdriveFileId)) {
                    Storage::disk('google')->delete($gdriveFileId);
                }
            } catch (\Throwable $e) {
                Log::warning('Gagal menghapus file di Google Drive saat hapus photo_result', [
                    'photo_result_id' => $result->getKey(),
                    'gdrive_file_id' => $gdriveFileId,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // 2. Hapus file lokal/storage jika path-nya ada
        if (! empty($localPath)) {
            $cleanPath = ltrim(preg_replace('#^/?(storage/|public/)#', '', (string) $localPath), '/');
            foreach (['public', 'local'] as $disk) {
                try {
                    if (Storage::disk($disk)->exists($cleanPath)) {
                        Storage::disk($disk)->delete($cleanPath);
                    }
                    ImageThumbnail::delete($disk, $cleanPath, $disk === 'local' ? 480 : 420);
                } catch (\Throwable $e) {
                    Log::warning('Gagal menghapus file lokal photo_result', [
                        'disk' => $disk,
                        'path' => $cleanPath,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        // 3. Hapus record database di dalam transaksi
        DB::transaction(function () use ($result) {
            $result->delete();
        });

        CatalogCache::forgetGallery();

        return response()->json([
            'message' => 'Data hasil foto berhasil dihapus.',
            'deleted_id' => $result->getKey(),
        ], 200);
    }
}
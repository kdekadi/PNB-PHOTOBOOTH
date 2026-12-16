<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PhotoController extends Controller
{
    // Mencari data foto berdasarkan token. Yang disimpan hanya hash token.
    private function findByToken(string $token)
    {
        return DB::table('qr_downloads')
            ->join(
                'photo_results',
                'qr_downloads.id_photo_results',
                '=',
                'photo_results.id_photo_results'
            )
            ->where('qr_downloads.token_hash', hash('sha256', $token))
            ->select(
                'qr_downloads.id_qr_downloads',
                'qr_downloads.expires_at as qr_expires_at',
                'photo_results.id_photo_results',
                'photo_results.id_frames',
                'photo_results.id_backgrounds',
                'photo_results.created_at',
                'photo_results.expires_at',
                'photo_results.storage_path'
            )
            ->first();
    }

    // POST /api/photos/segment (publik, dibatasi throttle di route)
    // Menerima foto orang, membalas PNG tanpa latar + token. Foto asli tidak disimpan.
    public function segment(Request $request)
    {
        $data = $request->validate([
            'photo'          => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'id_frames'      => ['nullable', Rule::exists('frames', 'id_frames')->where('is_active', true)],
            'id_backgrounds' => ['nullable', Rule::exists('backgrounds', 'id_backgrounds')->where('is_active', true)],
            'skip_ai'        => ['nullable', 'boolean'],
        ]);

        $skipAi = $request->boolean('skip_ai', false);
        $token = Str::random(48);
        $now = now();
        $qrExpiresAt = $now->copy()->addHours(24);
        // Masa retensi file lokal 2 minggu (selaras dengan CleanupExpiredPhotos)
        $photoExpiresAt = $now->copy()->addWeeks(2);

        // INSERT berpasangan: gagal satu, batal semua
        [$idPhotoResult, $idJob] = DB::transaction(function () use ($data, $token, $now, $qrExpiresAt, $photoExpiresAt, $skipAi) {
            $idPhotoResult = DB::table('photo_results')->insertGetId([
                'id_frames'         => $data['id_frames'] ?? null,
                'id_backgrounds'    => $data['id_backgrounds'] ?? null,
                'is_gallery_public' => false,
                'created_at'        => $now,
                'expires_at'        => $photoExpiresAt,
            ], 'id_photo_results');

            DB::table('qr_downloads')->insert([
                'id_photo_results' => $idPhotoResult,
                'token_hash'       => hash('sha256', $token),
                'expires_at'       => $qrExpiresAt,
                'download_count'   => 0,
            ]);

            $idJob = null;
            if (! $skipAi) {
                $idJob = DB::table('ai_jobs')->insertGetId([
                    'id_photo_results' => $idPhotoResult,
                    'task_type'        => 'segmentation',
                    'status'           => 'processing',
                    'provider'         => 'u2net',
                    'started_at'       => $now,
                ], 'id_ai_jobs');
            }

            return [$idPhotoResult, $idJob];
        });

        $file = $request->file('photo');

        // Mode tanpa AI (hanya inisialisasi token sesi untuk /final)
        if ($skipAi) {
            return response(file_get_contents($file->getRealPath()), 200)
                ->header('Content-Type', $file->getMimeType() ?: 'image/png')
                ->header('X-Photo-Token', $token)
                ->header('X-Photo-Result-Id', (string) $idPhotoResult);
        }

        $aiUrl = config('services.ai.url');
        if (empty($aiUrl)) {
            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status'        => 'failed',
                'error_message' => 'Konfigurasi services.ai.url belum diatur.',
                'completed_at'  => now(),
            ]);

            return response()->json([
                'message' => 'Layanan AI belum dikonfigurasi (cek AI_SERVICE_URL di .env)',
            ], 502);
        }

        try {
            $response = Http::timeout(120)
                ->attach(
                    'file',
                    file_get_contents($file->getRealPath()),
                    'photo.' . ($file->extension() ?: 'png')
                )
                ->post(rtrim($aiUrl, '/') . '/segment');

            if ($response->failed()) {
                throw new \RuntimeException('Layanan AI gagal, status ' . $response->status());
            }

            $processSeconds = $response->header('X-Process-Time');

            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status'       => 'completed',
                'result'       => json_encode([
                    'process_seconds' => $processSeconds !== '' ? $processSeconds : null,
                ]),
                'completed_at' => now(),
            ]);

            // PNG tanpa latar dikirim langsung ke browser, tidak disimpan di server
            return response($response->body(), 200)
                ->header('Content-Type', 'image/png')
                ->header('X-Photo-Token', $token)
                ->header('X-Photo-Result-Id', (string) $idPhotoResult);
        } catch (\Throwable $e) {
            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at'  => now(),
            ]);

            return response()->json([
                'message' => 'Pemrosesan AI gagal: ' . $e->getMessage(),
            ], 502);
        }
    }

    // POST /api/photos/{token}/final (publik, hanya pemegang token)
    public function final(Request $request, string $token)
    {
        $request->validate([
            'photo'            => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:8192'],
            'share_to_gallery' => ['nullable', 'boolean'],
        ]);

        $row = $this->findByToken($token);

        if (! $row) {
            return response()->json(['message' => 'Token tidak valid'], 404);
        }

        if ($row->qr_expires_at && Carbon::parse($row->qr_expires_at)->isPast()) {
            return response()->json(['message' => 'Token QR sudah kedaluwarsa'], 410);
        }

        if ($row->storage_path !== null) {
            return response()->json(['message' => 'Hasil sudah pernah diunggah'], 409);
        }

        $file = $request->file('photo');
        $ext = $file->extension() ?: 'png';
        $filename = Str::random(40) . '.' . $ext;
        $path = $file->storeAs('results', $filename, 'local');

        $driveFileId = null;
        $gdriveWebUrl = null;

        $frameName = $row->id_frames
            ? DB::table('frames')->where('id_frames', $row->id_frames)->value('name')
            : null;
        $bgName = $row->id_backgrounds
            ? DB::table('backgrounds')->where('id_backgrounds', $row->id_backgrounds)->value('name')
            : null;

        $dt = $row->created_at ? Carbon::parse($row->created_at) : now();
        $folderPath = $dt->format('Y/m/d');
        $frameSlug = Str::slug($frameName ?? 'no-frame');
        $bgSlug = Str::slug($bgName ?? 'no-bg');
        $driveFileName = sprintf(
            '%s_id%d_%s_%s.%s',
            $dt->format('Ymd_His'),
            $row->id_photo_results,
            $frameSlug,
            $bgSlug,
            $ext
        );
        $remotePath = "{$folderPath}/{$driveFileName}";

        try {
            $stream = Storage::disk('local')->readStream($path);
            $uploaded = false;

            if ($stream !== null) {
                $uploaded = Storage::disk('google')->put($remotePath, $stream);
                if (is_resource($stream)) {
                    fclose($stream);
                }
            }

            if ($uploaded) {
                $driveFileId = $remotePath;

                try {
                    $adapter = Storage::disk('google')->getAdapter();
                    if (method_exists($adapter, 'getService')) {
                        $service = $adapter->getService();
                        $fileId = method_exists($adapter, 'getFileId')
                            ? $adapter->getFileId($remotePath)
                            : null;

                        if ($fileId) {
                            $driveFileId = $fileId;
                            $permission = new \Google\Service\Drive\Permission([
                                'type' => 'anyone',
                                'role' => 'reader',
                            ]);
                            $service->permissions->create($fileId, $permission);

                            $meta = $service->files->get($fileId, ['fields' => 'webViewLink']);
                            $gdriveWebUrl = $meta->getWebViewLink();
                        }
                    }
                } catch (\Throwable $permError) {
                    report($permError);
                }

                if (! $gdriveWebUrl) {
                    try {
                        $gdriveWebUrl = Storage::disk('google')->url($remotePath);
                    } catch (\Throwable $urlError) {
                        $folderId = config('filesystems.disks.google.folder');
                        $gdriveWebUrl = $folderId
                            ? "https://drive.google.com/drive/folders/{$folderId}"
                            : null;
                    }
                }
            }
        } catch (\Throwable $driveError) {
            report($driveError);
            $driveFileId = null;
            $gdriveWebUrl = null;
        }

        $isGalleryPublic = $request->boolean('share_to_gallery', false);

        DB::table('photo_results')
            ->where('id_photo_results', $row->id_photo_results)
            ->update([
                'storage_path'      => $path,
                'gdrive_file_id'    => $driveFileId,
                'gdrive_web_url'    => $gdriveWebUrl,
                'is_gallery_public' => $isGalleryPublic,
            ]);

        if ($isGalleryPublic) {
            CatalogCache::forgetGallery();
        }

        return response()->json([
            'message'           => 'Hasil tersimpan',
            'id_photo_results'  => $row->id_photo_results,
            'download_url'      => url('/api/download/' . $token),
            'image_url'         => url('/api/gallery/' . $row->id_photo_results . '/image'),
            'gdrive_url'        => $gdriveWebUrl,
            'is_gallery_public' => $isGalleryPublic,
        ], 201);
    }

    // GET /api/download/{token} (publik, hanya pemegang token)
    public function download(string $token)
    {
        $row = $this->findByToken($token);

        if (! $row || $row->storage_path === null) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        if ($row->qr_expires_at && Carbon::parse($row->qr_expires_at)->isPast()) {
            return response()->json(['message' => 'Token QR sudah kedaluwarsa'], 410);
        }

        if (! Storage::disk('local')->exists($row->storage_path)) {
            return response()->json(['message' => 'File foto sudah tidak tersedia'], 410);
        }

        DB::table('qr_downloads')
            ->where('id_qr_downloads', $row->id_qr_downloads)
            ->increment('download_count');

        $extension = pathinfo($row->storage_path, PATHINFO_EXTENSION) ?: 'png';

        return Storage::disk('local')->download(
            $row->storage_path,
            'photobooth.' . $extension
        );
    }
}
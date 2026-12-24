<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Carbon\Carbon;
use Google\Client as GoogleClient;
use Google\Service\Drive as GoogleDrive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Permission;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PhotoController extends Controller
{
    // POST /api/photos/enhance-face: proxy perbaikan wajah ke layanan GFPGAN.
    public function enhanceFace(Request $request)
    {
        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'strength' => ['required', 'numeric', 'between:0,1'],
        ]);

        $aiUrl = rtrim((string) config('services.ai.url'), '/');
        if ($aiUrl === '') {
            return response()->json(['message' => 'Layanan AI belum dikonfigurasi.'], 502);
        }

        try {
            $response = Http::timeout(120)
                ->retry(2, 1000, fn ($exception) => $exception instanceof ConnectionException)
                ->attach(
                    'file',
                    file_get_contents($data['photo']->getRealPath()),
                    'photo.' . ($data['photo']->extension() ?: 'png')
                )
                ->post($aiUrl . '/enhance-face', [
                    'strength' => (float) $data['strength'],
                ]);

            if ($response->failed()) {
                return response()->json([
                    'message' => 'Perbaikan wajah gagal diproses oleh layanan AI.',
                ], 502);
            }

            return response($response->body(), 200)
                ->header('Content-Type', $response->header('Content-Type') ?: 'image/png');
        } catch (\Throwable $exception) {
            Log::warning('GFPGAN face enhancement request failed', [
                'message' => $exception->getMessage(),
            ]);

            return response()->json(['message' => 'Layanan perbaikan wajah tidak dapat dijangkau.'], 502);
        }
    }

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

    private function resolveDailyDriveFolderId(GoogleDrive $service, string $rootFolderId): string
    {
        $timezone = 'Asia/Makassar';
        $date = now($timezone)->format('Y-m-d');
        $cacheKey = "google-drive:daily-folder:{$rootFolderId}:{$date}";
        $lockKey = "{$cacheKey}:lock";
        $expiresAt = now($timezone)->endOfDay();

        return Cache::lock($lockKey, 30)->block(10, function () use ($service, $rootFolderId, $date, $cacheKey, $expiresAt): string {
            return Cache::remember($cacheKey, $expiresAt, function () use ($service, $rootFolderId, $date): string {
                $query = sprintf(
                    "name = '%s' and mimeType = 'application/vnd.google-apps.folder' and '%s' in parents and trashed = false",
                    $date,
                    $rootFolderId
                );

                $folders = $service->files->listFiles([
                    'q' => $query,
                    'pageSize' => 1,
                    'fields' => 'files(id, name)',
                ])->getFiles();

                if (! empty($folders)) {
                    return $folders[0]->getId();
                }

                $folder = $service->files->create(new DriveFile([
                    'name' => $date,
                    'mimeType' => 'application/vnd.google-apps.folder',
                    'parents' => [$rootFolderId],
                ]), ['fields' => 'id']);

                return $folder->getId();
            });
        });
    }

    // Upload file hasil akhir langsung ke Google Drive menggunakan OAuth 2.0.
    private function uploadToGoogleDrive(string $localFullPath, string $fileName, string $mimeType = 'image/png'): ?array
    {
        $folderId = config('filesystems.disks.google.folder') ?: env('GOOGLE_DRIVE_FOLDER_ID');
        $clientId = config('filesystems.disks.google.client_id') ?: env('GOOGLE_OAUTH_CLIENT_ID');
        $clientSecret = config('filesystems.disks.google.client_secret') ?: env('GOOGLE_OAUTH_CLIENT_SECRET');
        $refreshToken = config('filesystems.disks.google.refresh_token') ?: env('GOOGLE_OAUTH_REFRESH_TOKEN');

        if (empty($folderId) || empty($clientId) || empty($clientSecret) || empty($refreshToken)) {
            Log::warning('Google Drive OAuth upload dilewati: kredensial atau folder ID belum lengkap.', [
                'has_folder_id' => ! empty($folderId),
                'has_client_id' => ! empty($clientId),
                'has_client_secret' => ! empty($clientSecret),
                'has_refresh_token' => ! empty($refreshToken),
            ]);

            return null;
        }

        try {
            $client = new GoogleClient;
            $client->setClientId($clientId);
            $client->setClientSecret($clientSecret);
            $client->setAccessType('offline');
            $client->addScope(GoogleDrive::DRIVE_FILE);

            $tokenData = $client->fetchAccessTokenWithRefreshToken($refreshToken);
            if (isset($tokenData['error']) || empty($tokenData['access_token'])) {
                $error = $tokenData['error_description'] ?? $tokenData['error'] ?? 'Access token tidak diterima.';
                throw new \RuntimeException('Gagal refresh token OAuth: '.$error);
            }

            $service = new GoogleDrive($client);
            $targetFolderId = $this->resolveDailyDriveFolderId($service, $folderId);

            $fileMetadata = new DriveFile([
                'name' => $fileName,
                'parents' => [$targetFolderId],
            ]);

            $uploaded = $service->files->create($fileMetadata, [
                'data' => file_get_contents($localFullPath),
                'mimeType' => $mimeType,
                'uploadType' => 'multipart',
                'fields' => 'id, webViewLink',
            ]);

            $permission = new Permission([
                'type' => 'anyone',
                'role' => 'reader',
            ]);
            $service->permissions->create($uploaded->id, $permission);

            $webViewLink = $uploaded->getWebViewLink();
            if (! $webViewLink) {
                $meta = $service->files->get($uploaded->id, ['fields' => 'webViewLink']);
                $webViewLink = $meta->getWebViewLink();
            }

            return [
                'gdrive_file_id' => $uploaded->id,
                'gdrive_web_url' => $webViewLink,
            ];
        } catch (\Throwable $e) {
            Log::error('Google Drive OAuth upload gagal: '.$e->getMessage());

            return null;
        }
    }

    // POST /api/photos/segment (publik, dibatasi throttle di route)
    // Menerima foto orang, membalas PNG tanpa latar + token. Foto asli tidak disimpan.
    public function segment(Request $request)
    {
        $data = $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'id_frames' => ['nullable', Rule::exists('frames', 'id_frames')->where('is_active', true)],
            'id_backgrounds' => ['nullable', Rule::exists('backgrounds', 'id_backgrounds')->where('is_active', true)],
            'skip_ai' => ['nullable', 'boolean'],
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
                'id_frames' => $data['id_frames'] ?? null,
                'id_backgrounds' => $data['id_backgrounds'] ?? null,
                'is_gallery_public' => false,
                'created_at' => $now,
                'expires_at' => $photoExpiresAt,
            ], 'id_photo_results');

            DB::table('qr_downloads')->insert([
                'id_photo_results' => $idPhotoResult,
                'token_hash' => hash('sha256', $token),
                'expires_at' => $qrExpiresAt,
                'download_count' => 0,
            ]);

            $idJob = null;
            if (! $skipAi) {
                $idJob = DB::table('ai_jobs')->insertGetId([
                    'id_photo_results' => $idPhotoResult,
                    'task_type' => 'segmentation',
                    'status' => 'processing',
                    'provider' => 'u2net',
                    'started_at' => $now,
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
                'status' => 'failed',
                'error_message' => 'Konfigurasi services.ai.url belum diatur.',
                'completed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Layanan AI belum dikonfigurasi (cek AI_SERVICE_URL di .env)',
            ], 502);
        }

        try {
            $response = Http::timeout(120)
                ->retry(2, 1000, fn ($exception) => $exception instanceof ConnectionException)
                ->attach(
                    'file',
                    file_get_contents($file->getRealPath()),
                    'photo.'.($file->extension() ?: 'png')
                )
                ->post(rtrim($aiUrl, '/').'/process');

            if ($response->failed()) {
                throw new \RuntimeException('Layanan AI gagal, status '.$response->status());
            }

            $processSeconds = $response->header('X-Processing-Time');

            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status' => 'completed',
                'result' => json_encode([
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
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Pemrosesan AI gagal: '.$e->getMessage(),
            ], 502);
        }
    }

    // POST /api/photos/{token}/final (publik, hanya pemegang token)
    public function final(Request $request, string $token)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:8192'],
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
        $filename = Str::random(40).'.'.$ext;
        $path = $file->storeAs('results', $filename, 'local');

        $frameName = $row->id_frames
            ? DB::table('frames')->where('id_frames', $row->id_frames)->value('name')
            : null;
        $bgName = $row->id_backgrounds
            ? DB::table('backgrounds')->where('id_backgrounds', $row->id_backgrounds)->value('name')
            : null;

        $dt = $row->created_at ? Carbon::parse($row->created_at) : now();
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

        $localFullPath = Storage::disk('local')->path($path);
        $mimeType = $file->getMimeType() ?: 'image/png';
        $driveResult = $this->uploadToGoogleDrive($localFullPath, $driveFileName, $mimeType);

        $driveFileId = $driveResult['gdrive_file_id'] ?? null;
        $gdriveWebUrl = $driveResult['gdrive_web_url'] ?? null;
        $driveConfigured = collect([
            config('filesystems.disks.google.folder'),
            config('filesystems.disks.google.client_id'),
            config('filesystems.disks.google.client_secret'),
            config('filesystems.disks.google.refresh_token'),
        ])->every(fn ($value) => filled($value));
        $isGalleryPublic = $request->boolean('share_to_gallery', false);

        DB::table('photo_results')
            ->where('id_photo_results', $row->id_photo_results)
            ->update([
                'storage_path' => $path,
                'gdrive_file_id' => $driveFileId,
                'gdrive_web_url' => $gdriveWebUrl,
                'is_gallery_public' => $isGalleryPublic,
                'gallery_approved_at' => $isGalleryPublic ? now() : null,
            ]);

        if ($isGalleryPublic) {
            CatalogCache::forgetGallery();
        }

        return response()->json([
            'message' => 'Hasil tersimpan',
            'id_photo_results' => $row->id_photo_results,
            'download_url' => rtrim(config('app.photobooth_public_url'), '/').'/api/download/'.$token,
            'image_url' => url('/api/gallery/'.$row->id_photo_results.'/image'),
            'gdrive_url' => $gdriveWebUrl,
            'gdrive_message' => $gdriveWebUrl
                ? 'File tersedia di Google Drive.'
                : ($driveConfigured ? 'Upload ke Google Drive gagal. Periksa log Laravel dan konfigurasi folder/izin Drive.' : 'Google Drive belum dikonfigurasi. Atur kredensial OAuth dan folder ID pada .env.'),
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
            'photobooth.'.$extension
        );
    }
}

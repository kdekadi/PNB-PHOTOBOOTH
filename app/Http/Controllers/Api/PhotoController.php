<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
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
                'qr_downloads.expires_at',
                'photo_results.id_photo_results',
                'photo_results.storage_path'
            )
            ->first();
    }

    // POST /api/photos/segment (publik, dibatasi throttle di route)
    // Menerima foto orang, membalas PNG tanpa latar + token. Foto asli tidak disimpan.
    public function segment(Request $request)
    {
        $data = $request->validate([
            'photo'          => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:8192'],
            // Pengunjung hanya boleh memilih frame/background yang aktif
            'id_frames'      => ['nullable', Rule::exists('frames', 'id_frames')->where('is_active', true)],
            'id_backgrounds' => ['nullable', Rule::exists('backgrounds', 'id_backgrounds')->where('is_active', true)],
        ]);

        $token = Str::random(48);
        $now = now();
        $expiresAt = $now->copy()->addHours(24);

        // Tiga INSERT berpasangan: gagal satu, batal semua (tidak ada baris yatim)
        [$idPhotoResult, $idJob] = DB::transaction(function () use ($data, $token, $now, $expiresAt) {
            $idPhotoResult = DB::table('photo_results')->insertGetId([
                'id_frames'      => $data['id_frames'] ?? null,
                'id_backgrounds' => $data['id_backgrounds'] ?? null, // NULL = background galeri pengunjung
                'created_at'     => $now,
                'expires_at'     => $expiresAt,
            ], 'id_photo_results');

            DB::table('qr_downloads')->insert([
                'id_photo_results' => $idPhotoResult,
                'token_hash'       => hash('sha256', $token),
                'expires_at'       => $expiresAt,
                'download_count'   => 0,
            ]);

            $idJob = DB::table('ai_jobs')->insertGetId([
                'id_photo_results' => $idPhotoResult,
                'task_type'        => 'segmentation',
                'status'           => 'processing',
                'provider'         => 'u2net',
                'started_at'       => $now,
            ], 'id_ai_jobs');

            return [$idPhotoResult, $idJob];
        });

        $aiUrl = config('services.ai.url');
        if (empty($aiUrl)) {
            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status'        => 'failed',
                'error_message' => 'Konfigurasi services.ai.url belum diatur.',
                'completed_at'  => now(),
            ]);

            return response()->json(['message' => 'Layanan AI belum dikonfigurasi'], 502);
        }

        try {
            $file = $request->file('photo');

            $response = Http::timeout(120)
                ->attach(
                    'file',
                    file_get_contents($file->getRealPath()),
                    'photo.' . $file->extension()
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

            return response()->json(['message' => 'Pemrosesan AI gagal'], 502);
        }
    }

    // POST /api/photos/{token}/final (publik, hanya pemegang token)
    // Menerima gambar gabungan akhir. Disimpan di disk PRIVAT (bukan folder publik).
    public function final(Request $request, string $token)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:8192'],
        ]);

        $row = $this->findByToken($token);

        if (! $row) {
            return response()->json(['message' => 'Token tidak valid'], 404);
        }

        if (Carbon::parse($row->expires_at)->isPast()) {
            return response()->json(['message' => 'Token sudah kedaluwarsa'], 410);
        }

        if ($row->storage_path !== null) {
            return response()->json(['message' => 'Hasil sudah pernah diunggah'], 409);
        }

        $file = $request->file('photo');
        $filename = Str::random(40) . '.' . $file->extension();
        $path = $file->storeAs('results', $filename, 'local');

        DB::table('photo_results')
            ->where('id_photo_results', $row->id_photo_results)
            ->update(['storage_path' => $path]);

        return response()->json([
            'message'      => 'Hasil tersimpan',
            'download_url' => url('/api/download/' . $token),
        ], 201);
    }

    // GET /api/download/{token} (publik, hanya pemegang token)
    public function download(string $token)
    {
        $row = $this->findByToken($token);

        if (! $row || $row->storage_path === null) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        if (Carbon::parse($row->expires_at)->isPast()) {
            return response()->json(['message' => 'Token sudah kedaluwarsa'], 410);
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
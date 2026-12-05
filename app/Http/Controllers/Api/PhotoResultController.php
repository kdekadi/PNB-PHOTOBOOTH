<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PhotoResultController extends Controller
{
    // POST /api/photos/process
    public function process(Request $request)
    {
        $data = $request->validate([
            'photo'          => 'required|image|mimes:jpg,jpeg,png|max:5120',
            'id_frame'       => 'nullable|exists:frames,id_frame',
            'id_backgrounds' => 'nullable|exists:backgrounds,id_backgrounds',
        ]);

        $file = $request->file('photo');
        $ext  = $file->extension();

        // 1. Simpan foto asli sementara
        $original = $file->store('originals', 'public');

        // 2. Catat hasil foto (INSERT ke photo_results)
        $idPhoto = DB::table('photo_results')->insertGetId([
            'id_frame'       => $data['id_frame'] ?? null,
            'id_backgrounds' => $data['id_backgrounds'] ?? null,
            'storage_path'   => $original,
            'created_at'     => now(),
            'expires_at'     => now()->addDay(),
        ], 'id_photo_result');

        // 3. Catat pekerjaan AI (INSERT ke ai_jobs, status processing)
        $idJob = DB::table('ai_jobs')->insertGetId([
            'id_photo_result' => $idPhoto,
            'task_type'       => 'segmentation',
            'status'          => 'processing',
            // 'provider'        => 'u2net',
            'started_at'      => now(),
        ], 'id_ai_jobs');

        try {
            // 4. Kirim foto ke layanan AI (Python)
            $response = Http::timeout(120)
                ->attach('file', Storage::disk('public')->get($original), 'photo.' . $ext)
                ->post(config('services.ai.url') . '/segment');

            if ($response->failed()) {
                throw new \RuntimeException('Layanan AI gagal, status ' . $response->status());
            }

            // 5. Simpan gambar hasil
            $resultPath = 'results/' . $idPhoto . '.png';
            Storage::disk('public')->put($resultPath, $response->body());

            // Hapus foto asli (privasi): hanya hasil yang disimpan
            Storage::disk('public')->delete($original);

            // 6. Perbarui photo_results dan ai_jobs
            DB::table('photo_results')
                ->where('id_photo_result', $idPhoto)
                ->update(['storage_path' => $resultPath]);

            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status'       => 'completed',
                'result'       => json_encode([
                    'file'            => $resultPath,
                    'process_seconds' => $response->header('X-Process-Time'),
                ]),
                'completed_at' => now(),
            ]);

            return response()->json([
                'message'         => 'Foto berhasil diproses',
                'id_photo_result' => $idPhoto,
                'id_ai_jobs'      => $idJob,
                'url'             => Storage::disk('public')->url($resultPath),
            ], 201);
        } catch (\Throwable $e) {
            DB::table('ai_jobs')->where('id_ai_jobs', $idJob)->update([
                'status'        => 'failed',
                'error_message' => $e->getMessage(),
                'completed_at'  => now(),
            ]);

            return response()->json(['message' => 'Pemrosesan AI gagal'], 502);
        }
    }
}
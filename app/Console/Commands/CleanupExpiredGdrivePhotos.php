<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CleanupExpiredGdrivePhotos extends Command
{
    protected $signature = 'photos:cleanup-expired-gdrive';
    protected $description = 'Hapus file gambar di Google Drive yang berusia 1 bulan tanpa menghapus riwayat database';

    public function handle(): int
    {
        $oneMonthAgo = now()->subMonth();

        $expiredGdrive = DB::table('photo_results')
            ->whereNotNull('gdrive_file_id')
            ->where('created_at', '<', $oneMonthAgo)
            ->get(['id_photo_results', 'gdrive_file_id']);

        if ($expiredGdrive->isEmpty()) {
            $this->info('Tidak ada file gambar Google Drive berusia lebih dari 1 bulan.');
            return self::SUCCESS;
        }

        $deletedGdriveFiles = 0;

        foreach ($expiredGdrive as $row) {
            try {
                if (Storage::disk('google')->exists($row->gdrive_file_id)) {
                    Storage::disk('google')->delete($row->gdrive_file_id);
                    $deletedGdriveFiles++;
                }

                DB::table('photo_results')
                    ->where('id_photo_results', $row->id_photo_results)
                    ->update([
                        'gdrive_file_id' => null,
                        'gdrive_web_url' => null,
                    ]);
            } catch (\Throwable $e) {
                $this->warn("Gagal hapus GDrive id_photo_results={$row->id_photo_results}: {$e->getMessage()}");
            }
        }

        $this->info("Selesai: {$deletedGdriveFiles} file gambar Google Drive dihapus (riwayat database tetap disimpan).");

        return self::SUCCESS;
    }
}
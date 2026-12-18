<?php

namespace App\Console\Commands;

use App\Support\CatalogCache;
use App\Support\ImageThumbnail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CleanupExpiredPhotos extends Command
{
    protected $signature = 'photos:cleanup-expired';
    protected $description = 'Hapus file gambar lokal yang berusia 2 minggu tanpa menghapus riwayat database';

    public function handle(): int
    {
        $twoWeeksAgo = now()->subWeeks(2);

        $rows = DB::table('photo_results')
            ->whereNotNull('storage_path')
            ->where('created_at', '<', $twoWeeksAgo)
            ->get(['id_photo_results', 'storage_path']);

        if ($rows->isEmpty()) {
            $this->info('Tidak ada file gambar lokal berusia lebih dari 2 minggu.');
            return self::SUCCESS;
        }

        $deletedLocalFiles = 0;

        foreach ($rows as $row) {
            if (Storage::disk('local')->exists($row->storage_path)) {
                Storage::disk('local')->delete($row->storage_path);
                $deletedLocalFiles++;
            }
            ImageThumbnail::delete('local', $row->storage_path, 480);

            DB::table('photo_results')
                ->where('id_photo_results', $row->id_photo_results)
                ->update(['storage_path' => null]);
        }

        if ($deletedLocalFiles > 0) {
            CatalogCache::forgetGallery();
        }

        $this->info("Selesai: {$deletedLocalFiles} file gambar lokal dihapus (riwayat database tetap disimpan).");

        return self::SUCCESS;
    }
}
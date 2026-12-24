<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\Concerns\ManagesCatalogAssets;
use App\Http\Controllers\Controller;
use App\Support\CatalogCache;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDashboardController extends Controller
{
    use ManagesCatalogAssets;

    // GET /api/admin/bootstrap — satu endpoint untuk memuat ringkasan & katalog admin
    public function bootstrap(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $user = $request->user();
        $timezone = 'Asia/Makassar';
        $selectedYear = (int) ($validated['year'] ?? now($timezone)->year);
        $availableVisitYears = $this->availableVisitYears($timezone);
        $monthlyVisits = $this->monthlyVisitsForYear($selectedYear);

        $photoTotal = DB::table('photo_results')->count();
        $qrDownloadTotal = (int) DB::table('qr_downloads')->sum('download_count');

        $favoriteFrame = DB::table('frames')
            ->leftJoin('photo_results', 'frames.id_frames', '=', 'photo_results.id_frames')
            ->select('frames.name', DB::raw('COUNT(photo_results.id_photo_results) as total_used'))
            ->groupBy('frames.id_frames', 'frames.name')
            ->orderByDesc('total_used')
            ->orderBy('frames.name')
            ->first();

        $favoriteBackground = DB::table('backgrounds')
            ->leftJoin('photo_results', 'backgrounds.id_backgrounds', '=', 'photo_results.id_backgrounds')
            ->select('backgrounds.name', DB::raw('COUNT(photo_results.id_photo_results) as total_used'))
            ->groupBy('backgrounds.id_backgrounds', 'backgrounds.name')
            ->orderByDesc('total_used')
            ->orderBy('backgrounds.name')
            ->first();

        $categories = CatalogCache::rememberRows(CatalogCache::CATEGORIES_ALL, function () {
            return DB::table('categories')
                ->select('id_categories', 'name', 'type')
                ->orderBy('name')
                ->get();
        });

        $frames = CatalogCache::rememberRows(CatalogCache::FRAMES_ADMIN, function () {
            return DB::table('frames')
                ->leftJoin('categories', 'frames.id_categories', '=', 'categories.id_categories')
                ->select('frames.*', 'categories.name as category_name')
                ->orderBy('frames.id_frames')
                ->get();
        });

        $backgrounds = CatalogCache::rememberRows(CatalogCache::BACKGROUNDS_ADMIN, function () {
            return DB::table('backgrounds')
                ->leftJoin('categories', 'backgrounds.id_categories', '=', 'categories.id_categories')
                ->select('backgrounds.*', 'categories.name as category_name')
                ->orderBy('backgrounds.id_backgrounds')
                ->get();
        });

        $galleryCount = CatalogCache::rememberInt(CatalogCache::GALLERY_PUBLIC_COUNT, function () {
            return DB::table('photo_results')
                ->where('is_gallery_public', true)
                ->whereNotNull('storage_path')
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->count();
        });

        return response()->json([
            'user' => [
                'id_users' => $user->id_users,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'categories' => $categories->values(),
            'frames' => $this->withImageUrlCollection($frames),
            'backgrounds' => $this->withImageUrlCollection($backgrounds),
            'gallery_count' => $galleryCount,
            'monthly_visits' => $monthlyVisits,
            'selected_visit_year' => $selectedYear,
            'available_visit_years' => $availableVisitYears,
            'photo_total' => $photoTotal,
            'qr_download_total' => $qrDownloadTotal,
            'favorite_frame' => [
                'name' => $favoriteFrame->name ?? 'Belum ada',
                'total_used' => (int) ($favoriteFrame->total_used ?? 0),
            ],
            'favorite_background' => [
                'name' => $favoriteBackground->name ?? 'Belum ada',
                'total_used' => (int) ($favoriteBackground->total_used ?? 0),
            ],
        ]);
    }

    public function exportVisits(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'year' => ['required', 'integer', 'between:2000,2100'],
        ]);

        $year = (int) $validated['year'];
        $monthlyVisits = $this->monthlyVisitsForYear($year);

        return response()->streamDownload(function () use ($monthlyVisits, $year): void {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['Bulan', 'Tahun', 'Total Kunjungan'], ',', '"', '');

            foreach ($monthlyVisits as $visit) {
                fputcsv($file, [$visit['month_name'], $year, $visit['total']], ',', '"', '');
            }

            fputcsv($file, ['Total Tahunan', $year, $monthlyVisits->sum('total')], ',', '"', '');
            fclose($file);
        }, "kunjungan-web-{$year}.csv", [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Cache-Control' => 'no-store',
        ]);
    }

    private function availableVisitYears(string $timezone): Collection
    {
        $currentYear = now($timezone)->year;
        $years = DB::table('page_visits')
            ->selectRaw('EXTRACT(YEAR FROM visited_date)::integer AS year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->map(fn (mixed $year): int => (int) $year);

        return $years
            ->push($currentYear)
            ->unique()
            ->sortDesc()
            ->values();
    }

    private function monthlyVisitsForYear(int $year): Collection
    {
        $monthlyVisitTotals = DB::table('page_visits')
            ->selectRaw("TO_CHAR(visited_date, 'YYYY-MM') as month, COUNT(*) as total")
            ->whereBetween('visited_date', [sprintf('%04d-01-01', $year), sprintf('%04d-12-31', $year)])
            ->groupByRaw("TO_CHAR(visited_date, 'YYYY-MM')")
            ->pluck('total', 'month');

        $monthNames = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];

        return collect(range(1, 12))
            ->map(function (int $monthNumber) use ($year, $monthlyVisitTotals, $monthNames): array {
                $month = sprintf('%04d-%02d', $year, $monthNumber);

                return [
                    'month' => $month,
                    'month_name' => $monthNames[$monthNumber - 1],
                    'total' => (int) $monthlyVisitTotals->get($month, 0),
                ];
            })
            ->values();
    }
}

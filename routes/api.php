<?php

use App\Http\Controllers\Api\AdminDashboardController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BackgroundController;
use App\Http\Controllers\Api\BoothBootstrapController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FrameController;
use App\Http\Controllers\Api\GalleryController;
use App\Http\Controllers\Api\PhotoController;
use App\Http\Controllers\Api\PhotoResultController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->group(function () {
    Route::view('/login', 'admin.login');
    Route::view('/dashboard', 'admin.dashboard');
});

// Fitur Gallery
Route::get('/gallery', [GalleryController::class, 'index']);
Route::get('/gallery/{id}/image', [GalleryController::class, 'image']);

// Autentikasi Admin
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Rute Publik Pengunjung (Tanpa Login — khusus data aktif)
Route::get('/health/ai', function () {
    try {
        $response = Http::timeout(3)->get(rtrim(config('services.ai.url'), '/').'/health');

        if ($response->successful() && $response->json('status') === 'online') {
            return response()->json(['status' => 'online']);
        }

        return response()->json(['status' => 'offline'], 503);
    } catch (Throwable $e) {
        return response()->json(['status' => 'offline'], 503);
    }
})->middleware('throttle:30,1');

Route::get('/booth/bootstrap', BoothBootstrapController::class);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/frames', [FrameController::class, 'index']);
Route::get('/frames/{id}', [FrameController::class, 'showPublic']);

// Letakkan /backgrounds/popular sebelum /backgrounds/{id} agar tidak bentrok parameter
Route::get('/backgrounds/popular', [BackgroundController::class, 'popular']);
Route::get('/backgrounds', [BackgroundController::class, 'index']);
Route::get('/backgrounds/{id}', [BackgroundController::class, 'show']);

// Alur Foto Pengunjung: segmentasi AI -> unggah hasil akhir -> unduh lewat token QR
Route::post('/photos/segment', [PhotoController::class, 'segment'])->middleware('throttle:10,1');
Route::post('/photos/enhance-face', [PhotoController::class, 'enhanceFace'])->middleware('throttle:10,1');
Route::post('/photos/{token}/final', [PhotoController::class, 'final'])->middleware('throttle:15,1');
Route::get('/download/{token}', [PhotoController::class, 'download'])->middleware('throttle:30,1');

// Rute Admin (Wajib Bearer Token Sanctum)
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::patch('/me', [AuthController::class, 'updateMe']);
    Route::get('/bootstrap', [AdminDashboardController::class, 'bootstrap']);
    Route::get('/visits/export', [AdminDashboardController::class, 'exportVisits']);

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}', [CategoryController::class, 'show']);
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::match(['put', 'patch'], '/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    Route::get('/frames', [FrameController::class, 'indexAdmin']);
    Route::get('/frames/{id}', [FrameController::class, 'showAdmin']);
    Route::post('/frames', [FrameController::class, 'store']);
    Route::match(['put', 'patch'], '/frames/{id}', [FrameController::class, 'update']);
    Route::delete('/frames/{id}', [FrameController::class, 'destroy']);

    Route::get('/backgrounds/popular', [BackgroundController::class, 'popular']);
    Route::get('/backgrounds', [BackgroundController::class, 'indexAdmin']);
    Route::get('/backgrounds/{id}', [BackgroundController::class, 'showAdmin']);
    Route::post('/backgrounds', [BackgroundController::class, 'store']);
    Route::match(['put', 'patch'], '/backgrounds/{id}', [BackgroundController::class, 'update']);
    Route::delete('/backgrounds/{id}', [BackgroundController::class, 'destroy']);

    Route::delete('/photo-results/{id}', [PhotoResultController::class, 'destroy']);
});

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Api\AuthController;
// use App\Http\Controllers\Api\BackgroundController;
// use App\Http\Controllers\Api\PhotoController;
// use App\Http\Controllers\Api\PublicCatalogController;

// // ---------- Publik (tanpa login, dibatasi) ----------
// Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
// Route::get('public/backgrounds', [PublicCatalogController::class, 'backgrounds']);
// Route::get('public/frames', [PublicCatalogController::class, 'frames']);

// Route::post('photos/segment', [PhotoController::class, 'segment'])->middleware('throttle:10,1');
// Route::post('photos/{token}/final', [PhotoController::class, 'final'])->middleware('throttle:20,1');
// Route::get('download/{token}', [PhotoController::class, 'download'])->middleware('throttle:30,1');

// // ---------- Admin (token Bearer) ----------
// Route::middleware('auth:sanctum')->group(function () {
//     Route::get('me', [AuthController::class, 'me']);
//     Route::post('logout', [AuthController::class, 'logout']);

//     Route::get('backgrounds/popular', [BackgroundController::class, 'popular']);
//     Route::apiResource('backgrounds', BackgroundController::class);
// });

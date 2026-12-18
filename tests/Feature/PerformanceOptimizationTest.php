<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\CatalogCache;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PerformanceOptimizationTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        Storage::fake('public');
        Storage::fake('local');

        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table): void {
            $table->increments('id_users');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
        });

        Schema::create('categories', function (Blueprint $table): void {
            $table->increments('id_categories');
            $table->string('name', 100);
            $table->string('type', 20);
        });

        Schema::create('backgrounds', function (Blueprint $table): void {
            $table->increments('id_backgrounds');
            $table->unsignedInteger('id_users');
            $table->unsignedInteger('id_categories')->nullable();
            $table->string('name', 100);
            $table->string('storage_path', 255);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('frames', function (Blueprint $table): void {
            $table->increments('id_frames');
            $table->unsignedInteger('id_users');
            $table->unsignedInteger('id_categories')->nullable();
            $table->string('name', 120);
            $table->string('storage_path', 255);
            $table->string('layout', 30)->default('single');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('photo_results', function (Blueprint $table): void {
            $table->increments('id_photo_results');
            $table->unsignedInteger('id_frames')->nullable();
            $table->unsignedInteger('id_backgrounds')->nullable();
            $table->string('storage_path', 255)->nullable();
            $table->boolean('is_gallery_public')->default(false);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('expires_at')->nullable();
        });

        $adminId = DB::table('users')->insertGetId([
            'name'     => 'Admin PNB',
            'email'    => 'admin@pnb.ac.id',
            'password' => Hash::make('secret123'),
        ], 'id_users');

        $this->admin = User::findOrFail($adminId);
    }

    public function test_booth_bootstrap_returns_active_catalog_with_thumbnails_and_etag_304(): void
    {
        $catId = DB::table('categories')->insertGetId([
            'name' => 'Wisuda',
            'type' => 'frame',
        ], 'id_categories');

        $framePng = UploadedFile::fake()->image('frame.png', 800, 1200);
        $framePath = Storage::disk('public')->putFile('frames', $framePng);

        DB::table('frames')->insert([
            [
                'id_users'      => $this->admin->id_users,
                'id_categories' => $catId,
                'name'          => 'Frame Aktif',
                'storage_path'  => $framePath,
                'layout'        => 'strip_3',
                'is_active'     => true,
            ],
            [
                'id_users'      => $this->admin->id_users,
                'id_categories' => $catId,
                'name'          => 'Frame Nonaktif',
                'storage_path'  => $framePath,
                'layout'        => 'strip_3',
                'is_active'     => false,
            ],
        ]);

        $bgJpg = UploadedFile::fake()->image('bg.jpg', 1200, 800);
        $bgPath = Storage::disk('public')->putFile('backgrounds', $bgJpg);

        DB::table('backgrounds')->insert([
            'id_users'     => $this->admin->id_users,
            'name'         => 'Kampus PNB',
            'storage_path' => $bgPath,
            'is_active'    => true,
        ]);

        // Cold home view does not inline when cache is empty
        $this->get('/')->assertOk()->assertSee('const INLINE_BOOTSTRAP = null;', false);

        // Bootstrap endpoint returns active items + thumb_url + ETag
        $first = $this->getJson('/api/booth/bootstrap');
        $first->assertOk()
            ->assertJsonCount(1, 'categories')
            ->assertJsonCount(1, 'frames')
            ->assertJsonCount(1, 'backgrounds')
            ->assertJsonPath('frames.0.name', 'Frame Aktif');

        $thumbUrl = $first->json('frames.0.thumb_url');
        $this->assertNotEmpty($thumbUrl);
        $this->assertStringContainsString('/storage/thumbs/', $thumbUrl);

        $etag = $first->headers->get('ETag');
        $this->assertNotEmpty($etag);

        // Conditional request returns 304 Not Modified
        $this->getJson('/api/booth/bootstrap', ['If-None-Match' => $etag])
            ->assertStatus(304);

        // Home view now inlines warm catalog directly
        $this->get('/')->assertOk()->assertSee('Frame Aktif', false);
    }

    public function test_gallery_caching_thumbnail_serving_and_invalidation_on_delete(): void
    {
        $photoFile = UploadedFile::fake()->image('result.png', 1000, 1500);
        $storedPath = Storage::disk('local')->putFile('results', $photoFile);

        $photoId = DB::table('photo_results')->insertGetId([
            'storage_path'      => $storedPath,
            'is_gallery_public' => true,
            'created_at'        => now(),
            'expires_at'        => now()->addDays(7),
        ], 'id_photo_results');

        $galleryRes = $this->getJson('/api/gallery');
        $galleryRes->assertOk()
            ->assertJsonPath('total', 1)
            ->assertJsonPath('data.0.id', $photoId);

        $this->assertStringContainsString("gallery/{$photoId}/image?thumb=1", $galleryRes->json('data.0.thumb_url'));

        $galleryEtag = $galleryRes->headers->get('ETag');
        $this->assertNotEmpty($galleryEtag);
        $this->getJson('/api/gallery', ['If-None-Match' => $galleryEtag])->assertStatus(304);

        // Thumbnail endpoint returns cacheable WebP + supports 304
        $imgRes = $this->get("/api/gallery/{$photoId}/image?thumb=1");
        $imgRes->assertOk();
        $this->assertStringContainsString('max-age=86400', (string) $imgRes->headers->get('Cache-Control'));

        $imgEtag = $imgRes->headers->get('ETag');
        $this->assertNotEmpty($imgEtag);
        $this->get("/api/gallery/{$photoId}/image?thumb=1", ['If-None-Match' => $imgEtag])->assertStatus(304);

        // Deleting via admin endpoint invalidates gallery cache immediately
        Sanctum::actingAs($this->admin);
        $this->deleteJson("/api/admin/photo-results/{$photoId}")->assertOk();

        $afterDelete = $this->getJson('/api/gallery');
        $afterDelete->assertOk()->assertJsonPath('total', 0);
        $this->assertSame(2, CatalogCache::galleryVersion());
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_users');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
        });

        Schema::create('personal_access_tokens', function (Blueprint $table) {
            $table->id();
            $table->morphs('tokenable');
            $table->text('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->increments('id_categories');
            $table->string('name', 100);
            $table->string('type', 20);
        });

        Schema::create('backgrounds', function (Blueprint $table) {
            $table->increments('id_backgrounds');
            $table->unsignedInteger('id_users');
            $table->unsignedInteger('id_categories')->nullable();
            $table->string('name', 100);
            $table->string('storage_path', 255);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('frames', function (Blueprint $table) {
            $table->increments('id_frames');
            $table->unsignedInteger('id_users');
            $table->unsignedInteger('id_categories')->nullable();
            $table->string('name', 120);
            $table->string('storage_path', 255);
            $table->string('layout', 30)->default('single');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('photo_results', function (Blueprint $table) {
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
        Sanctum::actingAs($this->admin);
    }

    public function test_category_crud_and_type_validation(): void
    {
        // Create
        $createRes = $this->postJson('/api/admin/categories', [
            'name' => '  Wisuda   PNB  ',
            'type' => 'frame',
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('data.name', 'Wisuda PNB')
            ->assertJsonPath('data.type', 'frame');

        $catId = $createRes->json('data.id_categories');

        // Duplicate within same type rejected
        $this->postJson('/api/admin/categories', [
            'name' => 'wisuda pnb',
            'type' => 'frame',
        ])->assertStatus(422);

        // Same name in different type allowed
        $this->postJson('/api/admin/categories', [
            'name' => 'Wisuda PNB',
            'type' => 'background',
        ])->assertCreated();

        // List filtered by type and search
        $this->getJson('/api/admin/categories?type=frame&search=wisuda')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id_categories', $catId);

        // Show single
        $this->getJson("/api/admin/categories/{$catId}")
            ->assertOk()
            ->assertJsonPath('data.name', 'Wisuda PNB');

        // Update name
        $this->putJson("/api/admin/categories/{$catId}", [
            'name' => 'Wisuda Kampus',
            'type' => 'frame',
        ])->assertOk()
            ->assertJsonPath('data.name', 'Wisuda Kampus');

        // Delete
        $this->deleteJson("/api/admin/categories/{$catId}")
            ->assertOk();

        $this->assertDatabaseMissing('categories', ['id_categories' => $catId]);
    }

    public function test_background_crud_with_image_upload_and_storage_cleanup(): void
    {
        $bgCatId = DB::table('categories')->insertGetId([
            'name' => 'Kampus',
            'type' => 'background',
        ], 'id_categories');

        $frameCatId = DB::table('categories')->insertGetId([
            'name' => 'Border',
            'type' => 'frame',
        ], 'id_categories');

        // Reject wrong category type
        $this->post('/api/admin/backgrounds', [
            'name'          => 'Latar Salah Kategori',
            'id_categories' => $frameCatId,
            'image'         => UploadedFile::fake()->image('wrong.jpg'),
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // Create with image upload
        $createRes = $this->post('/api/admin/backgrounds', [
            'name'          => 'Gedung  PNB',
            'id_categories' => $bgCatId,
            'is_active'     => '1',
            'image'         => UploadedFile::fake()->image('gedung.jpg', 800, 600),
        ], ['Accept' => 'application/json']);

        $createRes->assertCreated()
            ->assertJsonPath('data.name', 'Gedung PNB')
            ->assertJsonPath('data.id_categories', $bgCatId);

        $bgId = $createRes->json('data.id_backgrounds');
        $firstPath = $createRes->json('data.storage_path');

        $this->assertStringStartsWith('backgrounds/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);
        $this->assertDatabaseHas('backgrounds', [
            'id_backgrounds' => $bgId,
            'storage_path'   => $firstPath,
        ]);

        // Duplicate name check does NOT store orphan file
        $filesBefore = Storage::disk('public')->allFiles('backgrounds');
        $this->post('/api/admin/backgrounds', [
            'name'  => 'gedung pnb',
            'image' => UploadedFile::fake()->image('dup.jpg'),
        ], ['Accept' => 'application/json'])->assertStatus(422);
        $this->assertSame($filesBefore, Storage::disk('public')->allFiles('backgrounds'));

        // Update via POST + _method=PUT (as sent by FormData in dashboard) with new image & clear category
        $updateRes = $this->post("/api/admin/backgrounds/{$bgId}", [
            '_method'       => 'PUT',
            'name'          => 'Gedung Baru',
            'id_categories' => '',
            'is_active'     => '0',
            'image'         => UploadedFile::fake()->image('gedung-baru.png', 800, 600),
        ], ['Accept' => 'application/json']);

        $updateRes->assertOk()
            ->assertJsonPath('data.name', 'Gedung Baru')
            ->assertJsonPath('data.id_categories', null);

        $secondPath = $updateRes->json('data.storage_path');
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        $this->assertFalse((bool) DB::table('backgrounds')->where('id_backgrounds', $bgId)->value('is_active'));

        // Search in admin list
        $this->getJson('/api/admin/backgrounds?search=baru')
            ->assertOk()
            ->assertJsonCount(1, 'data');

        // Delete removes DB record and file
        $this->deleteJson("/api/admin/backgrounds/{$bgId}")
            ->assertOk();

        $this->assertDatabaseMissing('backgrounds', ['id_backgrounds' => $bgId]);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_frame_crud_with_image_upload_layout_and_storage_cleanup(): void
    {
        $frameCatId = DB::table('categories')->insertGetId([
            'name' => 'Wisuda',
            'type' => 'frame',
        ], 'id_categories');

        // Create frame with image upload & layout
        $createRes = $this->post('/api/admin/frames', [
            'name'          => 'Frame Strip  PNB',
            'id_categories' => $frameCatId,
            'layout'        => 'strip_3',
            'is_active'     => '1',
            'image'         => UploadedFile::fake()->image('frame-strip.png', 600, 1800),
        ], ['Accept' => 'application/json']);

        $createRes->assertCreated()
            ->assertJsonPath('data.name', 'Frame Strip PNB')
            ->assertJsonPath('data.layout', 'strip_3')
            ->assertJsonPath('data.id_categories', $frameCatId);

        $frameId = $createRes->json('data.id_frames');
        $firstPath = $createRes->json('data.storage_path');

        $this->assertStringStartsWith('frames/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Update frame metadata only (keep existing image) via _method=PUT
        $metaUpdate = $this->post("/api/admin/frames/{$frameId}", [
            '_method'   => 'PUT',
            'name'      => 'Frame Grid 3x2 PNB',
            'layout'    => 'grid_3x2',
            'is_active' => '1',
        ], ['Accept' => 'application/json']);

        $metaUpdate->assertOk()
            ->assertJsonPath('data.name', 'Frame Grid 3x2 PNB')
            ->assertJsonPath('data.layout', 'grid_3x2')
            ->assertJsonPath('data.storage_path', $firstPath);

        Storage::disk('public')->assertExists($firstPath);

        // Update frame with new image replaces old file
        $imgUpdate = $this->post("/api/admin/frames/{$frameId}", [
            '_method' => 'PUT',
            'image'   => UploadedFile::fake()->image('frame-polaroid.png', 900, 1100),
        ], ['Accept' => 'application/json']);

        $imgUpdate->assertOk();
        $secondPath = $imgUpdate->json('data.storage_path');
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        // Cannot delete if referenced by photo_results
        $photoResultId = DB::table('photo_results')->insertGetId([
            'id_frames'    => $frameId,
            'storage_path' => 'results/sample.png',
        ], 'id_photo_results');

        $this->deleteJson("/api/admin/frames/{$frameId}")->assertStatus(409);
        Storage::disk('public')->assertExists($secondPath);

        // Delete succeeds once unreferenced and removes file
        DB::table('photo_results')->where('id_photo_results', $photoResultId)->delete();
        $this->deleteJson("/api/admin/frames/{$frameId}")->assertOk();

        $this->assertDatabaseMissing('frames', ['id_frames' => $frameId]);
        Storage::disk('public')->assertMissing($secondPath);
    }

    public function test_admin_dashboard_view_renders_crud_controls(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('login-form', false);
        $this->get('/admin/dashboard')->assertOk()->assertSee('Ringkasan Studio', false);
        $this->get('/api/admin/dashboard')->assertOk()->assertSee('Ringkasan Studio', false);

        $this->get('/admin/frames')
            ->assertOk()
            ->assertSee('field-layout', false)
            ->assertSee('field-image', false)
            ->assertSee('image-preview-wrap', false);

        $this->get('/admin/backgrounds')
            ->assertOk()
            ->assertSee('field-image', false)
            ->assertSee('image-preview-wrap', false);

        $this->get('/admin/categories')
            ->assertOk()
            ->assertSee('field-type', false)
            ->assertSee('category-form', false);

        $this->get('/admin/gallery')->assertOk()->assertSee('gallery-grid', false);
        $this->get('/admin/qr')->assertOk()->assertSee('qr-token-input', false);
    }

    public function test_admin_bootstrap_and_cached_sanctum_token_work(): void
    {
        $catId = DB::table('categories')->insertGetId([
            'name' => 'Event',
            'type' => 'frame',
        ], 'id_categories');

        DB::table('frames')->insert([
            'id_users'      => $this->admin->id_users,
            'id_categories' => $catId,
            'name'          => 'Frame Bootstrap',
            'storage_path'  => 'frames/bootstrap.png',
            'layout'        => 'single',
            'is_active'     => true,
        ]);

        // Bootstrap endpoint returns combined data
        $this->getJson('/api/admin/bootstrap')
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@pnb.ac.id')
            ->assertJsonCount(1, 'categories')
            ->assertJsonCount(1, 'frames')
            ->assertJsonPath('gallery_count', 0);

        // Real Sanctum token caching + invalidation on logout
        app('auth')->forgetGuards();
        $plainTextToken = $this->admin->createToken('test-token')->plainTextToken;

        $this->withToken($plainTextToken)
            ->getJson('/api/admin/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'admin@pnb.ac.id');

        // Second call uses cached token + user
        $this->withToken($plainTextToken)
            ->getJson('/api/admin/bootstrap')
            ->assertOk()
            ->assertJsonPath('user.email', 'admin@pnb.ac.id');

        // Logout invalidates token cache immediately
        $this->withToken($plainTextToken)
            ->postJson('/api/admin/logout')
            ->assertOk();

        app('auth')->forgetGuards();
        $this->withToken($plainTextToken)
            ->getJson('/api/admin/me')
            ->assertStatus(401);
    }
}

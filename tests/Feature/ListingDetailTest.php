<?php

use App\Models\Category;
use App\Models\Chat;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('listing detail shows specs, seller, views and location', function () {
    $this->seed();
    $listing = Listing::where('title', 'Trek Marlin 5 Mountain Bike - Medium Frame')->first();
    $this->get($listing->url())->assertOk()
        ->assertSee('Trek Marlin 5')
        ->assertSee('$180')
        ->assertSee('David Miller')
        ->assertSee('Verified Seller')
        ->assertSee('Trek')
        ->assertSee('Marlin 5')
        ->assertSee('Lincoln Park')
        ->assertSee('Safety Tips');
    expect($listing->fresh()->views)->toBe(143);
});

test('a draft listing is hidden from guests', function () {
    $listing = Listing::factory()->create(['status' => 'draft']);
    $this->get($listing->url())->assertNotFound();
});

test('a buyer can make an offer and it opens a chat thread', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live', 'price_cents' => 18000]);
    $this->actingAs($buyer)->post("/listing/{$listing->id}/offer", ['offer_dollars' => 160])->assertRedirect();
    $chat = Chat::first();
    expect($chat)->not->toBeNull();
    $this->assertDatabaseHas('messages', ['chat_id' => $chat->id, 'offer_cents' => 16000]);
});

test('a seller cannot make an offer on their own listing', function () {
    $seller = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live']);
    $this->actingAs($seller)->post("/listing/{$listing->id}/offer", ['offer_dollars' => 100])->assertRedirect();
    expect(Chat::count())->toBe(0);
});

test('an authenticated user can report a listing and admin can resolve it', function () {
    $user = User::factory()->create();
    $admin = User::factory()->create(['is_admin' => true]);
    $listing = Listing::factory()->create(['status' => 'live']);
    $this->actingAs($user)->post("/listing/{$listing->id}/report", ['reason' => 'Suspicious price'])->assertRedirect();
    $this->assertDatabaseHas('reports', ['listing_id' => $listing->id, 'status' => 'open']);
    $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Suspicious price');
    $report = \App\Models\Report::first();
    $this->actingAs($admin)->post("/admin/reports/{$report->id}/resolve")->assertRedirect();
    // Phase 2: resolving with an outcome marks the report actioned, not reviewed.
    expect($report->fresh()->status)->toBe('actioned');
});

test('a listing can be posted with a photo and a cover photo can be set', function () {
    Storage::fake('public');
    $user = User::factory()->create();
    $category = Category::factory()->create();
    // A real 1x1 JPEG: UploadedFile::fake()->image() needs the GD extension,
    // which is not installed on this VM, so build the file from real bytes.
    $path = sys_get_temp_dir() . '/bike-test.jpg';
    file_put_contents($path, base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFAABAAAAAAAAAAAAAAAAAAAACf/EABQQAQAAAAAAAAAAAAAAAAAAAAD/xAAUAQEAAAAAAAAAAAAAAAAAAAAA/8QAFBEBAAAAAAAAAAAAAAAAAAAAAP/aAAwDAQACEQMRAD8AvwH/2Q=='));
    $file = new UploadedFile($path, 'bike.jpg', 'image/jpeg', null, true);
    $this->actingAs($user)->post('/post', [
        'title' => 'Photo Bike',
        'description' => 'Bike with a photo.',
        'category_id' => $category->id,
        'condition' => 'good',
        'price_cents' => 10000,
        'location_neighbourhood' => 'Lincoln Park',
        'photos' => [$file],
        'action' => 'draft',
    ])->assertRedirect();
    $listing = Listing::firstWhere('title', 'Photo Bike');
    expect($listing->photos()->count())->toBe(1);
    expect($listing->photos()->first()->is_cover)->toBeTrue();
});

test('sitemap lists live listings', function () {
    $this->seed();
    $listing = Listing::where('title', 'Trek Marlin 5 Mountain Bike - Medium Frame')->first();
    $this->get('/sitemap.xml')->assertOk()->assertSee($listing->slug());
});

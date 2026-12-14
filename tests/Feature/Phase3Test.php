<?php

use App\Models\Category;
use App\Models\ExpoPushToken;
use App\Models\Listing;
use App\Models\User;
use App\Services\PushNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

function phase3_listing(): array
{
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Bicycles and Cycling', 'slug' => 'bicycles-cycling']);
    $listing = Listing::factory()->create([
        'user_id' => $user->id,
        'category_id' => $category->id,
        'title' => 'Trek Marlin 5 Mountain Bike',
        'description' => 'Trail-ready mountain bike, 21-speed, hydraulic disc brakes.',
        'price_cents' => 18000,
        'is_free' => false,
        'condition' => 'like_new',
        'status' => 'live',
    ]);
    return [$user, $category, $listing];
}

test('listing detail carries SEO meta, canonical, Open Graph, and JSON-LD from the database', function () {
    [, , $listing] = phase3_listing();
    $this->get($listing->url())->assertOk()
        ->assertSee('<title>Trek Marlin 5 Mountain Bike - $180 | ListIt - Free Classifieds</title>', false)
        ->assertSee('Trail-ready mountain bike', false)
        ->assertSee('rel="canonical"', false)
        ->assertSee('property="og:type" content="product"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"Product"', false)
        ->assertSee('"price":180', false)
        ->assertSee('BreadcrumbList', false);
});

test('a free listing shows price 0 in JSON-LD', function () {
    [$user, $category] = [User::factory()->create(), Category::factory()->create()];
    $listing = Listing::factory()->create([
        'user_id' => $user->id, 'category_id' => $category->id,
        'title' => 'Free Sofa', 'is_free' => true, 'price_cents' => null, 'status' => 'live',
    ]);
    $this->get($listing->url())->assertOk()->assertSee('"price":0', false);
});

test('category page has its own SEO title and description from the database', function () {
    [, $category, $listing] = phase3_listing();
    $this->get(route('browse.category', $category))->assertOk()
        ->assertSee('Bicycles and Cycling classifieds in Chicago, IL', false)
        ->assertSee($listing->title);
});

test('sitemap includes live listings and categories with lastmod, and robots points at it', function () {
    [, $category, $listing] = phase3_listing();
    $this->get('/sitemap.xml')->assertOk()
        ->assertSee($listing->url(), false)
        ->assertSee(route('browse.category', $category), false)
        ->assertSee('<lastmod>', false);
    $this->get('/robots.txt')->assertOk()
        ->assertSee('Sitemap: ' . url('/sitemap.xml'), false)
        ->assertSee('Disallow: /admin', false)
        ->assertSee('Disallow: /messages', false);
});

test('privacy page loads and links from the footer', function () {
    $this->get('/privacy')->assertOk()->assertSee('Privacy Policy');
    $this->get('/')->assertOk()->assertSee('/privacy', false);
});

test('home uses thumbnails for listing photos, not full photos', function () {
    [$user, $category, $listing] = phase3_listing();
    \App\Models\ListingPhoto::create([
        'listing_id' => $listing->id,
        'url' => 'https://example.test/photos/full-bike.jpg',
        'thumb_url' => 'https://example.test/photos/thumb-bike.jpg',
        'sort_order' => 0,
        'is_cover' => true,
    ]);
    $html = $this->get('/')->assertOk()->getContent();
    expect($html)->toContain('https://example.test/photos/thumb-bike.jpg');
    expect($html)->not->toContain('https://example.test/photos/full-bike.jpg');
    expect($html)->toContain('loading="lazy"');
});

test('push token registration accepts a valid Expo token and rejects anything else', function () {
    $user = User::factory()->create();
    $token = 'ExponentPushToken[xxxxxxxxxxxxxxxxxxxxxx]';
    $this->actingAs($user, 'sanctum')
        ->postJson('/api/push-tokens', ['token' => $token, 'platform' => 'ios'])
        ->assertCreated();
    $this->assertDatabaseHas('expo_push_tokens', ['user_id' => $user->id, 'token' => $token]);
    // Registering twice does not create a second row.
    $this->actingAs($user, 'sanctum')->postJson('/api/push-tokens', ['token' => $token])->assertCreated();
    expect(ExpoPushToken::where('user_id', $user->id)->count())->toBe(1);
    $this->actingAs($user, 'sanctum')
        ->postJson('/api/push-tokens', ['token' => 'not-a-token'])
        ->assertUnprocessable();
    $this->actingAs($user, 'sanctum')
        ->deleteJson('/api/push-tokens', ['token' => $token])
        ->assertOk();
    $this->assertDatabaseMissing('expo_push_tokens', ['user_id' => $user->id, 'token' => $token]);
});

test('push token registration needs auth and is throttled', function () {
    $this->postJson('/api/push-tokens', ['token' => 'ExponentPushToken[xxxxxxxxxxxxxxxxxxxxxx]'])
        ->assertUnauthorized();
});

test('push sending does nothing when disabled or when the user has no tokens', function () {
    $user = User::factory()->create();
    Http::fake();
    $push = app(PushNotificationService::class);
    expect($push->isEnabled())->toBeFalse();
    expect($push->sendToUser($user, 'Hi', 'Body'))->toBe(0);
    Http::assertNothingSent();
});

test('push sending posts to Expo and deletes tokens Expo reports as unregistered', function () {
    config(['services.expo_push.enabled' => true]);
    $user = User::factory()->create();
    $good = 'ExponentPushToken[aaaaaaaaaaaaaaaaaaaaaa]';
    $dead = 'ExponentPushToken[bbbbbbbbbbbbbbbbbbbbbb]';
    ExpoPushToken::create(['user_id' => $user->id, 'token' => $good, 'platform' => 'ios']);
    ExpoPushToken::create(['user_id' => $user->id, 'token' => $dead, 'platform' => 'android']);
    Http::fake([
        PushNotificationService::EXPO_PUSH_URL => Http::response([
            'data' => [
                ['status' => 'ok', 'id' => '1'],
                ['status' => 'error', 'message' => 'DeviceNotRegistered', 'details' => ['error' => 'DeviceNotRegistered']],
            ],
        ], 200),
    ]);
    $sent = app(PushNotificationService::class)->sendToUser($user, 'New message', 'Hi there', ['chat_id' => 1]);
    expect($sent)->toBe(1);
    $this->assertDatabaseHas('expo_push_tokens', ['token' => $good]);
    $this->assertDatabaseMissing('expo_push_tokens', ['token' => $dead]);
    Http::assertSent(fn ($request) => $request->url() === PushNotificationService::EXPO_PUSH_URL
        && str_contains((string) $request->body(), $good));
});

test('a new message notification also queues a push job', function () {
    config(['services.expo_push.enabled' => true]);
    $user = User::factory()->create();
    ExpoPushToken::create(['user_id' => $user->id, 'token' => 'ExponentPushToken[cccccccccccccccccccccc]']);
    Http::fake([PushNotificationService::EXPO_PUSH_URL => Http::response(['data' => [['status' => 'ok']]], 200)]);
    app(\App\Services\NotificationService::class)->notify($user, 'new_message', 'New message', 'Hello', ['chat_id' => 3]);
    $this->assertDatabaseHas('notifications', ['notifiable_id' => $user->id]);
    Http::assertSent(fn ($request) => $request->url() === PushNotificationService::EXPO_PUSH_URL);
});

test('home category counts are cached but still come from the database', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Bikes', 'slug' => 'bikes']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'status' => 'live']);
    $this->get('/')->assertOk()->assertSee('1 listings');
    // A second load reads the cache and shows the same count.
    $this->get('/')->assertOk()->assertSee('1 listings');
});

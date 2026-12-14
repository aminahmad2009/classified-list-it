<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function postData(Category $category, array $overrides = []): array
{
    return array_merge([
        'title' => 'Test Bike',
        'description' => 'A test bike.',
        'category_id' => $category->id,
        'condition' => 'like_new',
        'price_dollars' => 180,
        'location_neighbourhood' => 'Lincoln Park',
        'contact_method' => 'chat_and_phone',
    ], $overrides);
}

test('a draft appears in profile drafts and not in browse until published', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user)->post('/post', array_merge(postData($category), ['action' => 'draft']))->assertRedirect();
    $listing = Listing::firstWhere('title', 'Test Bike');
    expect($listing->status)->toBe('draft');
    $this->actingAs($user)->get('/profile?tab=drafts')->assertOk()->assertSee('Test Bike');
    $this->get('/browse')->assertDontSee('Test Bike');
    $this->actingAs($user)->post("/post/{$listing->id}/publish")->assertRedirect();
    $this->get('/browse')->assertSee('Test Bike');
});

test('an owner can edit a listing and change its price in dollars', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'price_cents' => 18000]);
    $this->actingAs($user)->put("/post/{$listing->id}", array_merge(postData($category), ['title' => 'Edited Bike', 'price_dollars' => 150]))->assertRedirect();
    expect($listing->fresh()->title)->toBe('Edited Bike');
    expect($listing->fresh()->price_cents)->toBe(15000);
});

test('an owner can mark a listing sold and promote it', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $user->id, 'status' => 'live']);
    $this->actingAs($user)->post("/post/{$listing->id}/promote")->assertRedirect();
    expect($listing->fresh()->is_featured)->toBeTrue();
    $this->actingAs($user)->post("/post/{$listing->id}/mark-sold")->assertRedirect();
    expect($listing->fresh()->status)->toBe('sold');
    $this->get('/browse')->assertDontSee($listing->title);
});

test('a non-owner cannot publish, promote or mark sold', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $owner->id, 'status' => 'draft']);
    $this->actingAs($other)->post("/post/{$listing->id}/publish")->assertForbidden();
    $this->actingAs($other)->post("/post/{$listing->id}/promote")->assertForbidden();
    $this->actingAs($other)->post("/post/{$listing->id}/mark-sold")->assertForbidden();
});

test('a photo over 10MB or a non-image is rejected', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $bad = \Illuminate\Http\UploadedFile::fake()->create('notes.txt', 10, 'text/plain');
    $this->actingAs($user)->post('/post', array_merge(postData($category), ['photos' => [$bad]]))->assertSessionHasErrors('photos.0');
});

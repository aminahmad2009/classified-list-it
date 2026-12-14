<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a guest cannot see the post page', function () {
    $this->get('/post')->assertRedirect('/login');
});

test('an authenticated user can post a listing as a draft and publish it from review', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user)->post('/post', [
        'title' => 'Trek Marlin 5 Mountain Bike',
        'description' => 'Trail-ready mountain bike.',
        'category_id' => $category->id,
        'condition' => 'like_new',
        'price_cents' => 18000,
        'location_neighbourhood' => 'Lincoln Park',
        'action' => 'publish',
    ])->assertRedirect();
    // Phase 1 flow: store creates a draft, publish happens on the review step.
    $this->assertDatabaseHas('listings', ['title' => 'Trek Marlin 5 Mountain Bike', 'status' => 'draft', 'price_cents' => 18000]);
    $listing = Listing::firstWhere('title', 'Trek Marlin 5 Mountain Bike');
    $this->get('/browse')->assertDontSee('Trek Marlin 5 Mountain Bike');
    $this->actingAs($user)->post("/post/{$listing->id}/publish")->assertRedirect();
    $this->assertDatabaseHas('listings', ['title' => 'Trek Marlin 5 Mountain Bike', 'status' => 'live']);
    $this->get('/browse')->assertSee('Trek Marlin 5 Mountain Bike');
});

test('a free listing stores a null price', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user)->post('/post', [
        'title' => 'Free Office Desk',
        'description' => 'Free desk.',
        'category_id' => $category->id,
        'condition' => 'good',
        'is_free' => true,
        'price_cents' => 5000,
        'location_neighbourhood' => 'Wicker Park',
        'action' => 'publish',
    ]);
    $listing = Listing::firstWhere('title', 'Free Office Desk');
    expect($listing->price_cents)->toBeNull();
    expect($listing->priceLabel())->toBe('FREE');
});

test('a listing title over 100 characters is rejected', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user)->post('/post', [
        'title' => str_repeat('a', 101),
        'description' => 'Too long.',
        'category_id' => $category->id,
        'condition' => 'good',
        'location_neighbourhood' => 'Lincoln Park',
    ])->assertSessionHasErrors('title');
});

test('only the owner can edit a listing', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($other)->get("/post/{$listing->id}/edit")->assertForbidden();
    $this->actingAs($owner)->get("/post/{$listing->id}/edit")->assertOk();
});

test('only the owner can delete a listing', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $owner->id]);
    $this->actingAs($other)->delete("/post/{$listing->id}")->assertForbidden();
    $this->actingAs($owner)->delete("/post/{$listing->id}")->assertRedirect();
    $this->assertDatabaseMissing('listings', ['id' => $listing->id]);
});

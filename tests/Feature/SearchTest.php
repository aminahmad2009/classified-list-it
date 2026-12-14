<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('browse lists live listings and hides drafts', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Live Bike', 'status' => 'live']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Draft Bike', 'status' => 'draft']);
    $this->get('/browse')->assertOk()->assertSee('Live Bike')->assertDontSee('Draft Bike');
});

test('search by keyword finds the matching listing', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Trek Marlin 5 Mountain Bike', 'status' => 'live']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Wooden Dining Table', 'status' => 'live']);
    $this->get('/browse?q=Mountain')->assertOk()->assertSee('Trek Marlin 5')->assertDontSee('Wooden Dining Table');
});

test('free only filter shows free listings only', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Free Sofa', 'is_free' => true, 'price_cents' => null, 'status' => 'live']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Paid Bike', 'is_free' => false, 'price_cents' => 18000, 'status' => 'live']);
    $this->get('/browse?free_only=1')->assertOk()->assertSee('Free Sofa')->assertDontSee('Paid Bike');
});

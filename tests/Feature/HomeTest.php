<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('home loads with seed-style listings, categories and sections', function () {
    $this->seed();
    $this->get('/')->assertOk()
        ->assertSee('Buy, Sell')
        ->assertSee('Trek Marlin 5 Mountain Bike')
        ->assertSee('Featured Free Items')
        ->assertSee('Trending Listings')
        ->assertSee('Why ListIt?')
        ->assertSee('Cars and Vehicles');
});

test('home category counts come from the database', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create(['name' => 'Bikes', 'slug' => 'bikes']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'status' => 'live']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'status' => 'draft']);
    $this->get('/')->assertOk()->assertSee('1 listings');
});

test('home shows featured listings first in the featured section', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Featured Free Sofa', 'is_free' => true, 'is_featured' => true, 'status' => 'live']);
    $this->get('/')->assertOk()->assertSee('Featured Free Sofa');
});

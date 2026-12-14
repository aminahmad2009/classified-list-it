<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function makeListing(array $overrides = []): Listing
{
    $user = $overrides['user_id'] ?? User::factory()->create()->id;
    $category = $overrides['category_id'] ?? Category::factory()->create()->id;
    unset($overrides['user_id'], $overrides['category_id']);
    return Listing::factory()->create(array_merge([
        'user_id' => $user, 'category_id' => $category, 'status' => 'live',
        'latitude' => 41.8781, 'longitude' => -87.6298,
    ], $overrides));
}

test('browse filters by category', function () {
    $catA = Category::factory()->create(['slug' => 'bikes']);
    $catB = Category::factory()->create(['slug' => 'furniture']);
    makeListing(['category_id' => $catA->id, 'title' => 'Bike One']);
    makeListing(['category_id' => $catB->id, 'title' => 'Sofa One']);
    $this->get('/browse?category=bikes')->assertOk()->assertSee('Bike One')->assertDontSee('Sofa One');
    $this->get('/browse/bikes')->assertOk()->assertSee('Bike One')->assertDontSee('Sofa One');
});

test('browse filters by price range and condition', function () {
    makeListing(['title' => 'Cheap Bike', 'price_cents' => 5000, 'condition' => 'good']);
    makeListing(['title' => 'Expensive Bike', 'price_cents' => 90000, 'condition' => 'like_new']);
    makeListing(['title' => 'Very Good Bike', 'price_cents' => 15000, 'condition' => 'very_good']);
    $this->get('/browse?min_price=100&max_price=200')->assertOk()->assertSee('Very Good Bike')->assertDontSee('Cheap Bike')->assertDontSee('Expensive Bike');
    $this->get('/browse?condition=very_good')->assertOk()->assertSee('Very Good Bike')->assertDontSee('Cheap Bike');
});

test('browse sorts by price low to high and high to low', function () {
    makeListing(['title' => 'Low Price Item', 'price_cents' => 1000]);
    makeListing(['title' => 'High Price Item', 'price_cents' => 90000]);
    $low = $this->get('/browse?sort=price_low')->assertOk();
    $low->assertSee('Low Price Item');
    $content = $low->getContent();
    expect(strpos($content, 'Low Price Item'))->toBeLessThan(strpos($content, 'High Price Item'));
    $high = $this->get('/browse?sort=price_high')->assertOk()->getContent();
    expect(strpos($high, 'High Price Item'))->toBeLessThan(strpos($high, 'Low Price Item'));
});

test('browse distance filter keeps nearby listings and drops far ones', function () {
    makeListing(['title' => 'Nearby Bike', 'latitude' => 41.8781, 'longitude' => -87.6298]);
    makeListing(['title' => 'Far Bike', 'latitude' => 42.5, 'longitude' => -88.5]);
    $this->get('/browse?distance=15')->assertOk()->assertSee('Nearby Bike')->assertDontSee('Far Bike');
    $this->get('/browse?distance=100')->assertOk()->assertSee('Nearby Bike')->assertSee('Far Bike');
});

test('browse seller type filters private and business sellers', function () {
    $private = User::factory()->create(['seller_type' => 'private']);
    $business = User::factory()->create(['seller_type' => 'business']);
    makeListing(['user_id' => $private->id, 'title' => 'Private Bike']);
    makeListing(['user_id' => $business->id, 'title' => 'Business Bike']);
    $this->get('/browse?seller_type=business')->assertOk()->assertSee('Business Bike')->assertDontSee('Private Bike');
    $this->get('/browse?seller_type=private')->assertOk()->assertSee('Private Bike')->assertDontSee('Business Bike');
});

test('browse result count comes from the database, not a hard-coded total', function () {
    makeListing(['title' => 'Only Listing Here']);
    $this->get('/browse')->assertOk()->assertSee('1 Results Found')->assertDontSee('1,248 Results Found');
});

test('browse list view renders', function () {
    makeListing(['title' => 'List View Bike']);
    $this->get('/browse?view=list')->assertOk()->assertSee('List View Bike')->assertSee('list-view');
});

test('an authenticated user can save a search and run it from their profile', function () {
    $user = User::factory()->create();
    makeListing(['title' => 'Saved Search Bike']);
    $this->actingAs($user)->post('/saved-searches', ['query' => 'Bike', 'filters' => ['condition' => 'good']])->assertRedirect();
    $this->assertDatabaseHas('saved_searches', ['user_id' => $user->id, 'query' => 'Bike']);
    $this->actingAs($user)->get('/profile')->assertOk()->assertSee('Bike');
    $this->actingAs($user)->get('/browse?q=Bike')->assertOk()->assertSee('Saved Search Bike');
});

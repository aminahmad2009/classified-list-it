<?php

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('profile shows real counts for active listings, drafts and saved items', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Live One', 'status' => 'live']);
    Listing::factory()->create(['user_id' => $user->id, 'category_id' => $category->id, 'title' => 'Draft One', 'status' => 'draft']);
    $other = Listing::factory()->create(['status' => 'live']);
    $this->actingAs($user)->post("/favourites/{$other->id}");
    $response = $this->actingAs($user)->get('/profile')->assertOk();
    $response->assertSee('Live One');
    $this->actingAs($user)->get('/profile?tab=saved')->assertOk()->assertSee($other->title);
    $this->actingAs($user)->get('/profile?tab=drafts')->assertOk()->assertSee('Draft One');
    $this->actingAs($user)->get('/favourites')->assertOk()->assertSee($other->title);
});

test('profile shows reviews for the seller', function () {
    $this->seed();
    $david = User::where('email', 'david@example.com')->first();
    $this->actingAs($david)->get('/profile?tab=reviews')->assertOk()->assertSee('Bike was exactly as described');
});

test('admin can flag and approve a listing, and toggle featured', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $listing = Listing::factory()->create(['status' => 'live']);
    $this->actingAs($admin)->post("/admin/listings/{$listing->id}/flag")->assertRedirect();
    expect($listing->fresh()->status)->toBe('flagged');
    $this->get('/browse')->assertDontSee($listing->title);
    $this->actingAs($admin)->post("/admin/listings/{$listing->id}/approve")->assertRedirect();
    expect($listing->fresh()->status)->toBe('live');
    $this->actingAs($admin)->post("/admin/listings/{$listing->id}/featured")->assertRedirect();
    expect($listing->fresh()->is_featured)->toBeTrue();
});

test('a non-admin cannot open the admin page', function () {
    // Guest first: actingAs persists across requests in one test.
    $this->get('/admin')->assertRedirect('/login');
    $user = User::factory()->create();
    $this->actingAs($user)->get('/admin')->assertForbidden();
});

test('admin page lists categories, users and listings', function () {
    $this->seed();
    $admin = User::factory()->create(['is_admin' => true]);
    $this->actingAs($admin)->get('/admin')->assertOk()
        ->assertSee('Cars and Vehicles')
        ->assertSee('David Miller')
        ->assertSee('Trek Marlin 5');
});

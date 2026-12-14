<?php

use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a user can favourite and unfavourite a listing', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->create(['status' => 'live']);
    $this->actingAs($user)->post("/favourites/{$listing->id}");
    $this->assertDatabaseHas('favourites', ['user_id' => $user->id, 'listing_id' => $listing->id]);
    $this->actingAs($user)->delete("/favourites/{$listing->id}");
    $this->assertDatabaseMissing('favourites', ['user_id' => $user->id, 'listing_id' => $listing->id]);
});

test('a guest cannot favourite a listing', function () {
    $listing = Listing::factory()->create(['status' => 'live']);
    $this->post("/favourites/{$listing->id}")->assertRedirect('/login');
});

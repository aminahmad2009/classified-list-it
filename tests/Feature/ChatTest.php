<?php

use App\Models\Chat;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a buyer can start a chat and send a message', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live']);
    $this->actingAs($buyer)->post("/listing/{$listing->id}/chat")->assertRedirect();
    $chat = Chat::first();
    expect($chat)->not->toBeNull();
    $this->actingAs($buyer)->post("/messages/{$chat->id}", ['body' => 'Is $160 cash okay?'])->assertRedirect();
    $this->assertDatabaseHas('messages', ['chat_id' => $chat->id, 'body' => 'Is $160 cash okay?']);
});

test('a third user cannot read a chat', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $third = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live']);
    $chat = Chat::create(['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'seller_id' => $seller->id, 'last_message_at' => now()]);
    $this->actingAs($third)->get("/messages/{$chat->id}")->assertForbidden();
    $this->actingAs($buyer)->get("/messages/{$chat->id}")->assertOk();
});

test('a guest cannot see messages', function () {
    $this->get('/messages')->assertRedirect('/login');
});

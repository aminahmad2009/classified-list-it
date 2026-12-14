<?php

use App\Livewire\ChatBox;
use App\Livewire\FavouriteButton;
use App\Livewire\PostWizard;
use App\Livewire\SearchFilters;
use App\Models\Category;
use App\Models\Chat;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('favourite button toggles through Livewire', function () {
    $user = User::factory()->create();
    $listing = Listing::factory()->create(['status' => 'live']);
    $this->actingAs($user);
    Livewire::test(FavouriteButton::class, ['listing' => $listing])
        ->assertSee('Save to Favorites')
        ->call('toggle')
        ->assertSee('Saved to Favorites');
    $this->assertDatabaseHas('favourites', ['user_id' => $user->id, 'listing_id' => $listing->id]);
    Livewire::test(FavouriteButton::class, ['listing' => $listing])
        ->call('toggle')
        ->assertSee('Save to Favorites');
    $this->assertDatabaseMissing('favourites', ['user_id' => $user->id, 'listing_id' => $listing->id]);
});

test('search filters component returns all filter fields', function () {
    Livewire::test(SearchFilters::class, ['filters' => ['q' => 'Bike', 'condition' => 'good', 'free_only' => 1]])
        ->assertSet('q', 'Bike')
        ->assertSet('condition', 'good')
        ->assertSet('freeOnly', true)
        ->call('apply')
        ->assertRedirect(route('browse.index', ['q' => 'Bike', 'free_only' => 1, 'condition' => 'good', 'sort' => 'recommended']));
});

test('post wizard validates each step and saves a draft', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);
    $wizard = Livewire::test(PostWizard::class)
        ->set('title', 'Wizard Bike')
        ->set('categoryId', $category->id)
        ->set('condition', 'like_new')
        ->call('nextStep')
        ->assertSet('step', 2)
        ->set('description', 'A wizard bike.')
        ->call('nextStep')
        ->assertSet('step', 3)
        ->set('locationNeighbourhood', 'Lincoln Park')
        ->set('priceDollars', 180)
        ->call('nextStep')
        ->assertSet('step', 4)
        ->call('save', 'draft')
        ->assertRedirect(route('profile.index'));
    $this->assertDatabaseHas('listings', ['title' => 'Wizard Bike', 'status' => 'draft', 'price_cents' => 18000]);
});

test('post wizard rejects a title over 100 characters on step one', function () {
    $user = User::factory()->create();
    $category = Category::factory()->create();
    $this->actingAs($user);
    Livewire::test(PostWizard::class)
        ->set('title', str_repeat('a', 101))
        ->set('categoryId', $category->id)
        ->call('nextStep')
        ->assertHasErrors('title');
});

test('chat box sends a message and an offer through Livewire', function () {
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live']);
    $chat = Chat::create(['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'seller_id' => $seller->id, 'last_message_at' => now()]);
    $this->actingAs($buyer);
    Livewire::test(ChatBox::class, ['chat' => $chat])
        ->set('body', 'Is $160 cash okay?')
        ->set('offerCents', 16000)
        ->call('send')
        ->assertSee('Is $160 cash okay?');
    $this->assertDatabaseHas('messages', ['chat_id' => $chat->id, 'body' => 'Is $160 cash okay?', 'offer_cents' => 16000]);
});

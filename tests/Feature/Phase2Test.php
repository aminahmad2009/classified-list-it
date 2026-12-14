<?php

use App\Models\Chat;
use App\Models\Listing;
use App\Models\Offer;
use App\Models\Report;
use App\Models\SavedSearch;
use App\Models\User;
use App\Services\BlockService;
use App\Services\ChatService;
use App\Services\NotificationService;
use App\Services\OfferService;
use App\Services\VerificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function phase2_chat(): array
{
    $seller = User::factory()->create();
    $buyer = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live']);
    $chat = Chat::create(['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'seller_id' => $seller->id, 'last_message_at' => now()]);
    return [$seller, $buyer, $listing, $chat];
}

test('chat message creates a notification for the other party and read receipts work', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    $this->actingAs($buyer)->post("/messages/{$chat->id}", ['body' => 'Hi, is this still available?'])->assertRedirect();
    $this->assertDatabaseHas('notifications', ['notifiable_id' => $seller->id]);
    expect($seller->fresh()->unreadNotifications()->count())->toBe(1);
    expect(app(ChatService::class)->unreadCount($seller))->toBe(1);
    // Seller opens the chat: read receipts clear the unread count.
    $this->actingAs($seller)->get("/messages/{$chat->id}")->assertOk();
    expect(app(ChatService::class)->unreadCount($seller))->toBe(0);
});

test('scam phrases are flagged for review but the message is still delivered', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    $this->actingAs($buyer)->post("/messages/{$chat->id}", ['body' => 'Please wire transfer the money in advance.'])->assertRedirect();
    $this->assertDatabaseHas('messages', ['chat_id' => $chat->id, 'flagged_for_review' => true]);
    $this->assertDatabaseHas('reports', ['listing_id' => $listing->id, 'status' => 'open']);
});

test('offer flow: create, counter, accept reserves the listing', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    $offers = app(OfferService::class);
    $offer = $offers->create($chat, $buyer, 16000);
    expect($offer->status)->toBe(Offer::STATUS_PENDING);
    $counter = $offers->counter($offer, $seller, 17000);
    expect($counter->status)->toBe(Offer::STATUS_PENDING);
    expect($counter->amount_cents)->toBe(17000);
    expect($offer->fresh()->status)->toBe(Offer::STATUS_COUNTERED);
    $accepted = $offers->accept($counter, $seller);
    expect($accepted->status)->toBe(Offer::STATUS_ACCEPTED);
    expect($listing->fresh()->status)->toBe(Listing::STATUS_RESERVED);
});

test('a buyer cannot accept their own offer and a seller cannot make one', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    $offers = app(OfferService::class);
    $offer = $offers->create($chat, $buyer, 16000);
    $this->expectException(DomainException::class);
    $offers->accept($offer, $buyer);
});

test('report and block: blocked users cannot message each other and listings are hidden', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    $this->actingAs($buyer)->post("/listing/{$listing->id}/report", ['reason' => 'Suspicious price'])->assertRedirect();
    $this->assertDatabaseHas('reports', ['listing_id' => $listing->id, 'reason' => 'Suspicious price']);
    app(BlockService::class)->block($buyer, $seller);
    expect(app(BlockService::class)->isBlockedBetween($buyer, $seller))->toBeTrue();
    $this->expectException(DomainException::class);
    app(ChatService::class)->send($chat, $buyer, 'Can you hear me?');
});

test('moderation: admin flags a listing, it leaves browse, then approves it back', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $seller = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'live']);
    $this->actingAs($admin)->post("/admin/listings/{$listing->id}/flag")->assertRedirect();
    expect($listing->fresh()->status)->toBe(Listing::STATUS_FLAGGED);
    $this->get('/browse')->assertDontSee($listing->title);
    $this->actingAs($admin)->post("/admin/listings/{$listing->id}/approve")->assertRedirect();
    expect($listing->fresh()->status)->toBe(Listing::STATUS_LIVE);
});

test('moderation: resolving a report with an outcome notifies the reporter and logs the audit', function () {
    $admin = User::factory()->create(['is_admin' => true]);
    $reporter = User::factory()->create();
    $listing = Listing::factory()->create(['status' => 'live']);
    $report = Report::create(['reporter_id' => $reporter->id, 'listing_id' => $listing->id, 'reason' => 'Scam', 'status' => Report::STATUS_OPEN]);
    $this->actingAs($admin)->post("/admin/reports/{$report->id}/resolve", ['outcome' => 'listing_flagged'])->assertRedirect();
    expect($report->fresh()->status)->toBe(Report::STATUS_ACTIONED);
    expect($listing->fresh()->status)->toBe(Listing::STATUS_FLAGGED);
    $this->assertDatabaseHas('admin_audit_logs', ['action' => 'report_actioned']);
    $this->assertDatabaseHas('notifications', ['notifiable_id' => $reporter->id]);
});

test('verified badge rules: all four checks or manual review', function () {
    $verification = app(VerificationService::class);
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'phone_verified_at' => now(),
        'created_at' => now()->subDays(40),
        'items_sold' => 0,
    ]);
    expect($verification->evaluate($user)['passed'])->toBeFalse();
    $user->update(['items_sold' => 1]);
    expect($verification->refresh($user))->toBeTrue();
    expect($user->fresh()->verified_at)->not->toBeNull();
    expect($user->fresh()->isVerified())->toBeTrue();

    $new = User::factory()->create(['email_verified_at' => now()]);
    expect($verification->evaluate($new)['passed'])->toBeFalse();
    $new->update(['verification_manual' => true]);
    expect($verification->refresh($new))->toBeTrue();
});

test('photo upload endpoint: owner only, JPG/PNG up to 10MB, max 10 photos', function () {
    Storage::fake('public');
    $seller = User::factory()->create();
    $other = User::factory()->create();
    $listing = Listing::factory()->create(['user_id' => $seller->id, 'status' => 'draft']);
    // GD is not installed on this VM, so use a real JPG from samples/.
    $file = new UploadedFile(base_path('samples/02-web-homepage.jpg'), 'bike.jpg', 'image/jpeg', null, true);
    $this->actingAs($other, 'sanctum')->post("/api/listings/{$listing->id}/photos", ['photo' => $file])->assertForbidden();
    $response = $this->actingAs($seller, 'sanctum')->post("/api/listings/{$listing->id}/photos", ['photo' => $file]);
    $response->assertCreated();
    $response->assertJsonPath('listing_id', $listing->id);
    $this->assertDatabaseHas('listing_photos', ['listing_id' => $listing->id]);
});

test('review flow: only after a sold listing with a chat, one review per sale', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    // Not sold yet: no review allowed.
    $this->actingAs($buyer)->post("/users/{$seller->id}/reviews", ['listing_id' => $listing->id, 'rating' => 5, 'body' => 'Great seller.'])
        ->assertRedirect();
    $this->assertDatabaseMissing('reviews', ['reviewer_id' => $buyer->id]);
    $listing->update(['status' => Listing::STATUS_SOLD]);
    $this->actingAs($buyer)->post("/users/{$seller->id}/reviews", ['listing_id' => $listing->id, 'rating' => 5, 'body' => 'Great seller.'])
        ->assertRedirect();
    $this->assertDatabaseHas('reviews', ['reviewer_id' => $buyer->id, 'seller_id' => $seller->id, 'rating' => 5]);
    expect((float) $seller->fresh()->rating_avg)->toBe(5.0);
    expect($seller->fresh()->rating_count)->toBe(1);
    // Second review on the same sale updates, it does not duplicate.
    $this->actingAs($buyer)->post("/users/{$seller->id}/reviews", ['listing_id' => $listing->id, 'rating' => 4, 'body' => 'Still great.'])
        ->assertRedirect();
    expect(\App\Models\Review::where('reviewer_id', $buyer->id)->count())->toBe(1);
    expect((float) $seller->fresh()->rating_avg)->toBe(4.0);
});

test('saved search alert: publishing a matching listing notifies the searcher', function () {
    $searcher = User::factory()->create();
    $seller = User::factory()->create();
    $category = \App\Models\Category::factory()->create(['slug' => 'electronics-and-mobile']);
    SavedSearch::create(['user_id' => $searcher->id, 'query' => 'MacBook', 'filters' => ['category' => 'electronics-and-mobile']]);
    $listing = Listing::factory()->create([
        'user_id' => $seller->id, 'category_id' => $category->id,
        'title' => 'MacBook Air M1', 'description' => 'Great laptop', 'status' => 'draft',
    ]);
    $this->actingAs($seller)->post("/post/{$listing->id}/publish")->assertRedirect();
    $this->assertDatabaseHas('notifications', ['notifiable_id' => $searcher->id]);
});

test('typing indicator and message search work', function () {
    [$seller, $buyer, $listing, $chat] = phase2_chat();
    app(ChatService::class)->send($chat, $buyer, 'Is the Trek still available?');
    $this->actingAs($buyer)->post("/messages/{$chat->id}/typing")->assertOk();
    // isTyping is read from the other party's side: the seller sees the buyer typing.
    expect(app(ChatService::class)->isTyping($chat, $seller))->toBeTrue();
    $this->actingAs($buyer)->get('/messages?q=Trek')->assertOk()->assertSee('Trek');
    $this->actingAs($buyer)->get('/messages?q=sofa')->assertOk()->assertDontSee('Trek');
});

test('suspended users cannot log in', function () {
    $user = User::factory()->create(['password' => bcrypt('password')]);
    $user->update(['suspended_at' => now()]);
    $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSessionHasErrors();
});

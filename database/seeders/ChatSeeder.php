<?php

namespace Database\Seeders;

use App\Models\Chat;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChatSeeder extends Seeder
{
    public function run(): void
    {
        $byEmail = fn (string $email) => User::where('email', $email)->first();
        $david = $byEmail('david@example.com');
        if (! $david) {
            return;
        }
        $threads = [
            ['buyer' => 'sarah@example.com', 'seller' => 'david@example.com', 'title' => 'Trek Marlin 5 Mountain Bike - Medium Frame', 'body' => 'Hey! Is $160 cash okay? I can pick up tonight.', 'offer_cents' => 16000],
            ['buyer' => 'david@example.com', 'seller' => 'sarah@example.com', 'title' => 'Leather Sofa Couch', 'body' => 'Is this still available for pick up tomorrow?', 'offer_cents' => null],
            ['buyer' => 'marcus@example.com', 'seller' => 'david@example.com', 'title' => 'Office Desk and Chair', 'body' => 'Thanks again! Appreciate the desk.', 'offer_cents' => null],
            ['buyer' => 'david@example.com', 'seller' => 'elena@example.com', 'title' => 'MacBook Air M1', 'body' => 'Great, see you at Starbuck\'s on Clark St.', 'offer_cents' => null],
            ['buyer' => 'jordan@example.com', 'seller' => 'david@example.com', 'title' => '2012 Honda Civic', 'body' => 'Are you free for a test drive this Saturday?', 'offer_cents' => null],
            ['buyer' => 'amy@example.com', 'seller' => 'david@example.com', 'title' => 'Acoustic Guitar', 'body' => 'Yes, strings are brand new.', 'offer_cents' => null],
        ];
        foreach ($threads as $thread) {
            $listing = Listing::where('title', $thread['title'])->first();
            $buyer = $byEmail($thread['buyer']);
            $seller = $byEmail($thread['seller']);
            if (! $listing || ! $buyer || ! $seller) {
                continue;
            }
            $chat = Chat::updateOrCreate(
                ['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'seller_id' => $seller->id],
                ['last_message_at' => now()]
            );
            $chat->messages()->updateOrCreate(
                ['body' => $thread['body']],
                ['sender_id' => $buyer->id, 'offer_cents' => $thread['offer_cents'], 'is_read' => false]
            );
        }
    }
}

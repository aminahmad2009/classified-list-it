<?php

namespace App\Services;

use App\Models\Chat;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;

class ChatService
{
    public function findOrCreate(Listing $listing, User $buyer): Chat
    {
        return Chat::firstOrCreate(
            ['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'seller_id' => $listing->user_id],
            ['last_message_at' => now()]
        );
    }

    public function send(Chat $chat, User $sender, string $body, ?int $offerCents = null): Message
    {
        $message = $chat->messages()->create([
            'sender_id' => $sender->id,
            'body' => $body,
            'offer_cents' => $offerCents,
            'is_read' => false,
        ]);
        $chat->update(['last_message_at' => now()]);
        return $message;
    }
}

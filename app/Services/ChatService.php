<?php

namespace App\Services;

use App\Events\MessageSent;
use App\Models\Chat;
use App\Models\Listing;
use App\Models\Message;
use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class ChatService
{
    public function __construct(
        protected BlockService $blocks,
        protected ScamCheck $scam,
        protected NotificationService $notifications,
    ) {
    }

    public function findOrCreate(Listing $listing, User $buyer): Chat
    {
        $seller = $listing->user;
        if ($this->blocks->isBlockedBetween($buyer, $seller)) {
            throw new \DomainException('You cannot message this seller.');
        }
        return Chat::firstOrCreate(
            ['listing_id' => $listing->id, 'buyer_id' => $buyer->id, 'seller_id' => $listing->user_id],
            ['last_message_at' => now()]
        );
    }

    public function send(Chat $chat, User $sender, string $body, ?int $offerCents = null): Message
    {
        $other = $chat->otherParty($sender);
        if ($this->blocks->isBlockedBetween($sender, $other)) {
            throw new \DomainException('You cannot message this user.');
        }
        $flagged = $this->scam->check($body);
        $message = $chat->messages()->create([
            'sender_id' => $sender->id,
            'body' => $body,
            'offer_cents' => $offerCents,
            'is_read' => false,
            'flagged_for_review' => $flagged !== [],
        ]);
        $chat->update(['last_message_at' => now()]);
        $this->markReadBy($chat, $sender);
        if ($flagged !== []) {
            Report::create([
                'reporter_id' => $sender->id,
                'listing_id' => $chat->listing_id,
                'reason' => 'Scam pattern flagged for review: ' . implode(', ', $flagged) . '. Message was delivered, not auto-blocked.',
                'status' => Report::STATUS_OPEN,
            ]);
        }
        $this->notifications->notifyMessage($other, $sender, $chat->listing, $chat->id);
        MessageSent::dispatch($message);
        return $message;
    }

    // System messages are written by the app (offer accepted, declined,
    // withdrawn), not by a user. They are not scam-checked and do not notify.
    public function sendSystem(Chat $chat, string $body): Message
    {
        $message = $chat->messages()->create([
            'sender_id' => $chat->seller_id,
            'body' => $body,
            'offer_cents' => null,
            'is_read' => false,
        ]);
        $chat->update(['last_message_at' => now()]);
        MessageSent::dispatch($message);
        return $message;
    }

    public function markRead(Chat $chat, User $user): void
    {
        $chat->messages()->where('sender_id', '!=', $user->id)->update(['is_read' => true]);
        $this->markReadBy($chat, $user);
    }

    public function markReadBy(Chat $chat, User $user): void
    {
        $column = $user->id === $chat->buyer_id ? 'buyer_read_at' : 'seller_read_at';
        $chat->update([$column => now()]);
    }

    public function unreadCount(User $user): int
    {
        return Message::whereHas('chat', function ($q) use ($user) {
            $q->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
        })->where('sender_id', '!=', $user->id)->where('is_read', false)->count();
    }

    // Typing indicator: the typing user posts to /messages/{chat}/typing,
    // which stores a short-lived cache key. The other side polls it through
    // the ChatBox component. No Reverb whisper client is needed.
    public function setTyping(Chat $chat, User $user): void
    {
        Cache::put('chat:' . $chat->id . ':typing:' . $user->id, true, 5);
    }

    public function isTyping(Chat $chat, User $user): bool
    {
        $otherId = $user->id === $chat->buyer_id ? $chat->seller_id : $chat->buyer_id;
        return (bool) Cache::get('chat:' . $chat->id . ':typing:' . $otherId, false);
    }
}

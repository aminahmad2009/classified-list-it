<?php

namespace App\Services;

use App\Models\Chat;
use App\Models\Listing;
use App\Models\Offer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OfferService
{
    public function __construct(
        protected ChatService $chatService,
        protected NotificationService $notifications,
    ) {
    }

    public function create(Chat $chat, User $buyer, int $amountCents, ?string $body = null): Offer
    {
        $listing = $chat->listing;
        return DB::transaction(function () use ($chat, $buyer, $amountCents, $body, $listing) {
            $message = $this->chatService->send($chat, $buyer,
                $body ?? ('I would like to offer $' . number_format($amountCents / 100) . ' for this item.'),
                $amountCents);
            $offer = Offer::create([
                'chat_id' => $chat->id,
                'listing_id' => $listing->id,
                'buyer_id' => $buyer->id,
                'seller_id' => $chat->seller_id,
                'message_id' => $message->id,
                'amount_cents' => $amountCents,
                'status' => Offer::STATUS_PENDING,
            ]);
            $message->update(['offer_id' => $offer->id]);
            $this->notifications->notifyOffer($chat->seller, $buyer, $listing, $offer->id, $amountCents, 'made');
            return $offer;
        });
    }

    public function accept(Offer $offer, User $seller): Offer
    {
        $this->assertSeller($offer, $seller);
        if (! $offer->isPending()) {
            throw new \DomainException('Only a pending offer can be accepted.');
        }
        return DB::transaction(function () use ($offer, $seller) {
            $offer->update(['status' => Offer::STATUS_ACCEPTED]);
            $listing = $offer->listing;
            if ($listing->status === Listing::STATUS_LIVE) {
                $listing->update(['status' => Listing::STATUS_RESERVED, 'reserved_at' => now()]);
            }
            $this->chatService->sendSystem($offer->chat,
                'Offer accepted: $' . number_format($offer->amount_cents / 100) . ' for ' . $listing->title . '. The listing is reserved for ' . $offer->buyer->name . '.');
            $this->notifications->notifyOffer($offer->buyer, $seller, $listing, $offer->id, $offer->amount_cents, 'accepted');
            return $offer->fresh();
        });
    }

    public function decline(Offer $offer, User $seller): Offer
    {
        $this->assertSeller($offer, $seller);
        if (! $offer->isPending()) {
            throw new \DomainException('Only a pending offer can be declined.');
        }
        $offer->update(['status' => Offer::STATUS_DECLINED]);
        $this->chatService->sendSystem($offer->chat,
            'Offer declined: $' . number_format($offer->amount_cents / 100) . ' for ' . $offer->listing->title . '.');
        $this->notifications->notifyOffer($offer->buyer, $seller, $offer->listing, $offer->id, $offer->amount_cents, 'declined');
        return $offer->fresh();
    }

    public function counter(Offer $old, User $user, int $amountCents, ?string $body = null): Offer
    {
        if (! $old->isPending()) {
            throw new \DomainException('Only a pending offer can be countered.');
        }
        if ($user->id !== $old->buyer_id && $user->id !== $old->seller_id) {
            throw new \DomainException('Only the buyer or seller can counter an offer.');
        }
        return DB::transaction(function () use ($old, $user, $amountCents, $body) {
            $old->update(['status' => Offer::STATUS_COUNTERED]);
            // A counter-offer is still an offer from the buyer to pay the
            // new amount to the seller; only the message sender changes.
            $message = $this->chatService->send($old->chat, $user,
                $body ?? ($user->name . ' counter-offered $' . number_format($amountCents / 100) . '.'),
                $amountCents);
            $new = Offer::create([
                'chat_id' => $old->chat_id,
                'listing_id' => $old->listing_id,
                'buyer_id' => $old->buyer_id,
                'seller_id' => $old->seller_id,
                'message_id' => $message->id,
                'amount_cents' => $amountCents,
                'status' => Offer::STATUS_PENDING,
            ]);
            $message->update(['offer_id' => $new->id]);
            $other = $user->id === $old->seller_id ? $old->buyer : $old->seller;
            $this->notifications->notifyOffer($other, $user, $old->listing, $new->id, $amountCents, 'made');
            return $new;
        });
    }

    public function withdraw(Offer $offer, User $buyer): Offer
    {
        if ($offer->buyer_id !== $buyer->id) {
            throw new \DomainException('Only the buyer can withdraw an offer.');
        }
        if (! $offer->isPending()) {
            throw new \DomainException('Only a pending offer can be withdrawn.');
        }
        $offer->update(['status' => Offer::STATUS_WITHDRAWN]);
        $this->chatService->sendSystem($offer->chat,
            'Offer withdrawn: $' . number_format($offer->amount_cents / 100) . ' for ' . $offer->listing->title . '.');
        return $offer->fresh();
    }

    protected function assertSeller(Offer $offer, User $seller): void
    {
        if ($offer->seller_id !== $seller->id) {
            throw new \DomainException('Only the seller can respond to this offer.');
        }
    }
}

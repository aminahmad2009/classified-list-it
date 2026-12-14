<?php

namespace App\Services;

use App\Models\Listing;
use App\Models\Review;
use App\Models\User;

class ReviewService
{
    // One review per buyer, seller, and listing. The seller must have a
    // sold listing for this buyer, or the reviewer must have bought from
    // them: a completed sale is a sold listing owned by the seller where
    // the reviewer was the buyer in a chat, or any sold listing when the
    // reviewer can show a chat on it. Keep the rule simple and checkable:
    // the listing must be sold and the reviewer must have a chat on it.
    public function canReview(User $reviewer, User $seller, ?Listing $listing): bool
    {
        if ($reviewer->id === $seller->id) {
            return false;
        }
        if ($listing) {
            if ($listing->user_id !== $seller->id || $listing->status !== Listing::STATUS_SOLD) {
                return false;
            }
            return $listing->chats()->where('buyer_id', $reviewer->id)->exists();
        }
        return $seller->listings()->where('status', Listing::STATUS_SOLD)
            ->whereHas('chats', fn ($q) => $q->where('buyer_id', $reviewer->id))->exists();
    }

    public function leave(User $reviewer, User $seller, ?Listing $listing, int $rating, ?string $body): Review
    {
        if (! $this->canReview($reviewer, $seller, $listing)) {
            throw new \DomainException('You can only review a seller after a completed sale.');
        }
        $review = Review::updateOrCreate(
            ['reviewer_id' => $reviewer->id, 'seller_id' => $seller->id, 'listing_id' => $listing?->id],
            ['rating' => $rating, 'body' => $body]
        );
        $this->refreshSellerRating($seller);
        return $review;
    }

    public function refreshSellerRating(User $seller): void
    {
        $avg = $seller->reviewsReceived()->avg('rating');
        $count = $seller->reviewsReceived()->count();
        $seller->update([
            'rating_avg' => $avg ? round((float) $avg, 1) : 0,
            'rating_count' => $count,
        ]);
    }
}

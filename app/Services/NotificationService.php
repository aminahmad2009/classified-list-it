<?php

namespace App\Services;

use App\Models\Listing;
use App\Models\SavedSearch;
use App\Models\User;
use App\Notifications\ListItNotification;
use Illuminate\Support\Facades\Notification;

class NotificationService
{
    // One database record per event, plus a mail when the app is configured
    // for it. Push notifications are Phase 3: these records and the API
    // below are what the push sender will read from later.
    public function notify(User $user, string $type, string $title, string $body, array $data = []): void
    {
        $user->notify(new ListItNotification($type, $title, $body, $data));
        // Phase 3: the same event also goes out as a push, but only as a
        // queued job, and only when Expo Push is enabled. With push
        // disabled (the default in local dev and tests) this is a no-op
        // and no HTTP call is made.
        \App\Jobs\SendPushNotification::dispatch(
            $user->id,
            $title,
            $body,
            array_filter([
                'chat_id' => $data['chat_id'] ?? null,
                'listing_id' => $data['listing_id'] ?? null,
                'offer_id' => $data['offer_id'] ?? null,
                'kind' => $type,
            ], fn ($value) => $value !== null),
        );
    }

    public function notifyMessage(User $recipient, User $sender, Listing $listing, int $chatId): void
    {
        $this->notify($recipient, 'new_message', 'New message from ' . $sender->name,
            $sender->name . ' messaged you about ' . $listing->title . '.',
            ['chat_id' => $chatId, 'listing_id' => $listing->id, 'listing_title' => $listing->title]);
    }

    public function notifyOffer(User $recipient, User $sender, Listing $listing, int $offerId, int $amountCents, string $verb): void
    {
        $this->notify($recipient, 'offer_' . $verb, 'Offer ' . $verb . ' - ' . $listing->title,
            $sender->name . ' ' . $verb . ' an offer of $' . number_format($amountCents / 100) . ' for ' . $listing->title . '.',
            ['offer_id' => $offerId, 'listing_id' => $listing->id, 'amount_cents' => $amountCents]);
    }

    public function notifyReportActioned(User $reporter, string $outcome, ?int $listingId = null): void
    {
        $this->notify($reporter, 'report_actioned', 'Your report was reviewed',
            'A report you made was reviewed. Outcome: ' . $outcome . '.',
            ['listing_id' => $listingId]);
    }

    public function notifyListingStatus(User $owner, Listing $listing, string $status): void
    {
        $this->notify($owner, 'listing_' . $status, 'Listing ' . $status,
            'Your listing "' . $listing->title . '" is now ' . $status . '.',
            ['listing_id' => $listing->id, 'status' => $status]);
    }

    // When a new live listing matches a saved search, notify that user once.
    // Filters are the same shape SavedSearchController stores: query plus
    // the browse filter array (category slug, min/max price, free_only,
    // condition, distance is skipped here because it needs coordinates).
    public function alertForListing(Listing $listing): int
    {
        $count = 0;
        $searches = SavedSearch::with('user')->get();
        foreach ($searches as $search) {
            if ($search->user_id === $listing->user_id) {
                continue;
            }
            if (! $this->matches($search, $listing)) {
                continue;
            }
            $this->notify($search->user, 'saved_search_match', 'New listing matches your saved search',
                '"' . $listing->title . '" (' . $listing->priceLabel() . ') matches a search you saved.',
                ['listing_id' => $listing->id, 'saved_search_id' => $search->id]);
            $count++;
        }
        return $count;
    }

    public function matches(SavedSearch $search, Listing $listing): bool
    {
        $filters = (array) ($search->filters ?? []);
        if ($search->query) {
            $term = strtolower($search->query);
            $hay = strtolower($listing->title . ' ' . $listing->description);
            if (! str_contains($hay, $term)) {
                return false;
            }
        }
        if (! empty($filters['category'])) {
            $listing->loadMissing('category');
            if ($listing->category?->slug !== $filters['category']) {
                return false;
            }
        }
        if (! empty($filters['free_only']) && ! $listing->is_free) {
            return false;
        }
        if (isset($filters['min_price']) && $filters['min_price'] !== '' && $listing->price_cents !== null
            && $listing->price_cents < (int) $filters['min_price'] * 100) {
            return false;
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '' && $listing->price_cents !== null
            && $listing->price_cents > (int) $filters['max_price'] * 100) {
            return false;
        }
        if (! empty($filters['condition']) && $listing->condition !== $filters['condition']) {
            return false;
        }
        return true;
    }
}

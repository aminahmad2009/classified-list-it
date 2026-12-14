<?php

namespace App\Services;

use App\Models\Listing;
use App\Models\Report;

class ModerationService
{
    public function flag(Listing $listing, string $reason = 'Flagged by moderator'): void
    {
        $listing->update(['status' => Listing::STATUS_FLAGGED]);
    }

    public function approve(Listing $listing): void
    {
        $listing->update(['status' => Listing::STATUS_LIVE]);
    }

    public function reportCount(Listing $listing): int
    {
        return Report::where('listing_id', $listing->id)->where('status', Report::STATUS_OPEN)->count();
    }
}

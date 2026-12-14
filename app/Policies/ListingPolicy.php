<?php

namespace App\Policies;

use App\Models\Listing;
use App\Models\User;

class ListingPolicy
{
    public function view(?User $user, Listing $listing): bool
    {
        if ($listing->status === Listing::STATUS_LIVE) {
            return true;
        }
        return $user !== null && ($user->id === $listing->user_id || $user->is_admin ?? false);
    }

    public function update(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }

    public function delete(User $user, Listing $listing): bool
    {
        return $user->id === $listing->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }
}

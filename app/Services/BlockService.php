<?php

namespace App\Services;

use App\Models\Block;
use App\Models\User;

class BlockService
{
    public function isBlockedBetween(User $a, User $b): bool
    {
        return Block::where(function ($q) use ($a, $b) {
            $q->where('blocker_id', $a->id)->where('blocked_id', $b->id);
        })->orWhere(function ($q) use ($a, $b) {
            $q->where('blocker_id', $b->id)->where('blocked_id', $a->id);
        })->exists();
    }

    public function block(User $blocker, User $blocked, ?string $reason = null): Block
    {
        return Block::firstOrCreate(
            ['blocker_id' => $blocker->id, 'blocked_id' => $blocked->id],
            ['reason' => $reason]
        );
    }

    public function unblock(User $blocker, User $blocked): void
    {
        Block::where('blocker_id', $blocker->id)->where('blocked_id', $blocked->id)->delete();
    }

    // User ids this user must not see listings from, and vice versa.
    public function blockedUserIdsFor(User $user): array
    {
        $out = Block::where('blocker_id', $user->id)->pluck('blocked_id')->all();
        $in = Block::where('blocked_id', $user->id)->pluck('blocker_id')->all();
        return array_values(array_unique(array_merge($out, $in)));
    }
}

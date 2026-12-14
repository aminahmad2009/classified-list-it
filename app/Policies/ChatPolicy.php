<?php

namespace App\Policies;

use App\Models\Chat;
use App\Models\User;

class ChatPolicy
{
    public function view(User $user, Chat $chat): bool
    {
        return $user->id === $chat->buyer_id || $user->id === $chat->seller_id;
    }
}

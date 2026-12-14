<?php

use App\Models\Chat;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{chat}', function ($user, Chat $chat) {
    return $user->id === $chat->buyer_id || $user->id === $chat->seller_id;
});

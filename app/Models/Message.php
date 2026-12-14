<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['chat_id', 'sender_id', 'body', 'offer_cents', 'offer_id', 'flagged_for_review', 'is_read'];

    protected $casts = ['offer_cents' => 'integer', 'is_read' => 'boolean', 'flagged_for_review' => 'boolean'];

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }

    // Read receipt: the other party has opened the chat after this message.
    public function isReadByOther(Chat $chat): bool
    {
        $readAt = $this->sender_id === $chat->buyer_id ? $chat->seller_read_at : $chat->buyer_read_at;
        return $readAt !== null && $readAt->greaterThanOrEqualTo($this->created_at);
    }
}

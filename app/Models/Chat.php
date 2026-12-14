<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $fillable = ['listing_id', 'buyer_id', 'seller_id', 'last_message_at', 'buyer_read_at', 'seller_read_at'];

    protected $casts = ['last_message_at' => 'datetime', 'buyer_read_at' => 'datetime', 'seller_read_at' => 'datetime'];

    public function listing()
    {
        return $this->belongsTo(Listing::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class)->orderBy('created_at');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    public function pendingOffer()
    {
        return $this->hasOne(Offer::class)->where('status', Offer::STATUS_PENDING)->latestOfMany();
    }

    public function unreadCountFor(User $user): int
    {
        return $this->messages()->where('sender_id', '!=', $user->id)->where('is_read', false)->count();
    }

    public function otherParty(User $user): User
    {
        return $this->buyer_id === $user->id ? $this->seller : $this->buyer;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_ACCEPTED = 'accepted';
    public const STATUS_DECLINED = 'declined';
    public const STATUS_COUNTERED = 'countered';
    public const STATUS_WITHDRAWN = 'withdrawn';

    protected $fillable = [
        'chat_id', 'listing_id', 'buyer_id', 'seller_id', 'message_id', 'amount_cents', 'status',
    ];

    protected $casts = ['amount_cents' => 'integer'];

    public function chat()
    {
        return $this->belongsTo(Chat::class);
    }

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

    public function message()
    {
        return $this->belongsTo(Message::class);
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function amountLabel(): string
    {
        return '$' . number_format($this->amount_cents / 100);
    }
}

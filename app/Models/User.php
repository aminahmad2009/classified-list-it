<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'phone_visible',
        'location_city', 'location_state', 'avatar_url', 'is_admin',
        'rating_avg', 'rating_count', 'items_sold', 'response_rate',
        'seller_type',
    ];

    public function sellerTypeLabel(): string
    {
        return $this->seller_type === 'business' ? 'Business' : 'Private Seller';
    }

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'phone_verified_at' => 'datetime',
        'verified_at' => 'datetime',
        'password' => 'hashed',
        'phone_visible' => 'boolean',
        'is_admin' => 'boolean',
        'rating_avg' => 'decimal:1',
        'items_sold' => 'integer',
        'response_rate' => 'integer',
    ];

    public function listings()
    {
        return $this->hasMany(Listing::class);
    }

    public function favourites()
    {
        return $this->hasMany(Favourite::class);
    }

    public function savedSearches()
    {
        return $this->hasMany(SavedSearch::class);
    }

    public function chatsAsBuyer()
    {
        return $this->hasMany(Chat::class, 'buyer_id');
    }

    public function chatsAsSeller()
    {
        return $this->hasMany(Chat::class, 'seller_id');
    }

    public function reviewsReceived()
    {
        return $this->hasMany(Review::class, 'seller_id');
    }

    public function isVerified(): bool
    {
        return $this->verified_at !== null;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Listing extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_LIVE = 'live';
    public const STATUS_SOLD = 'sold';
    public const STATUS_EXPIRED = 'expired';
    public const STATUS_FLAGGED = 'flagged';

    public const CONDITIONS = ['new', 'like_new', 'very_good', 'good', 'fair'];

    public const CONDITION_LABELS = [
        'new' => 'New',
        'like_new' => 'Like New',
        'very_good' => 'Very Good',
        'good' => 'Good',
        'fair' => 'Fair',
    ];

    public const CONTACT_METHODS = ['chat_and_phone', 'chat_only'];

    protected $fillable = [
        'user_id', 'category_id', 'title', 'description',
        'price_cents', 'is_free', 'price_type', 'condition', 'status',
        'location_neighbourhood', 'location_city', 'location_state',
        'latitude', 'longitude', 'views', 'expires_at',
        'contact_method', 'phone', 'phone_visible', 'is_featured',
    ];

    protected $casts = [
        'price_cents' => 'integer',
        'is_free' => 'boolean',
        'views' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'expires_at' => 'datetime',
        'phone_visible' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public static function labelForCondition(string $condition): string
    {
        return self::CONDITION_LABELS[$condition] ?? ucfirst(str_replace('_', ' ', $condition));
    }

    public function conditionLabel(): string
    {
        return self::labelForCondition($this->condition);
    }

    // Distance in miles from a point, or null when this listing has no coordinates.
    public function distanceFrom(float $lat, float $lng): ?float
    {
        if ($this->latitude === null || $this->longitude === null) {
            return null;
        }
        $lat1 = deg2rad($lat);
        $lat2 = deg2rad((float) $this->latitude);
        $dLat = $lat2 - $lat1;
        $dLng = deg2rad((float) $this->longitude - $lng);
        $a = sin($dLat / 2) * sin($dLat / 2) + cos($lat1) * cos($lat2) * sin($dLng / 2) * sin($dLng / 2);
        return round(3959 * 2 * asin(min(1, sqrt($a))), 1);
    }

    public function displayPhone(): ?string
    {
        if (! $this->phone_visible) {
            return null;
        }
        if ($this->phone) {
            return $this->phone;
        }
        if ($this->user && $this->user->phone_visible) {
            return $this->user->phone;
        }
        return null;
    }

    protected static function booted(): void
    {
        static::creating(function (Listing $listing) {
            if ($listing->is_free) {
                $listing->price_cents = null;
            }
        });
        static::updating(function (Listing $listing) {
            if ($listing->is_free) {
                $listing->price_cents = null;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function photos()
    {
        return $this->hasMany(ListingPhoto::class)->orderBy('sort_order');
    }

    public function coverPhoto()
    {
        return $this->hasOne(ListingPhoto::class)->where('is_cover', true);
    }

    public function specs()
    {
        return $this->hasMany(ListingSpec::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    public function favourites()
    {
        return $this->hasMany(Favourite::class);
    }

    public function scopeLive($query)
    {
        return $query->where('status', self::STATUS_LIVE);
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function priceLabel(): string
    {
        if ($this->is_free) {
            return 'FREE';
        }
        if ($this->price_cents === null) {
            return 'Contact seller';
        }
        $label = '$' . number_format($this->price_cents / 100);
        if ($this->price_type === 'rent_monthly') {
            $label .= '/mo';
        }
        return $label;
    }

    public function slug(): string
    {
        return Str::slug($this->title);
    }

    public function url(): string
    {
        return route('listings.show', ['listing' => $this->id, 'slug' => $this->slug()]);
    }
}

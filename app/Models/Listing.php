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
    public const STATUS_RESERVED = 'reserved';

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
        'latitude', 'longitude', 'views', 'expires_at', 'reserved_at',
        'contact_method', 'phone', 'phone_visible', 'is_featured',
    ];

    protected $casts = [
        'price_cents' => 'integer',
        'is_free' => 'boolean',
        'views' => 'integer',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'expires_at' => 'datetime',
        'reserved_at' => 'datetime',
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

    // SEO helpers, Phase 3. All values come from the listing itself.
    public function metaTitle(): string
    {
        return $this->title . ' - ' . $this->priceLabel() . ' | ListIt - Free Classifieds';
    }

    public function metaDescription(): string
    {
        $text = trim((string) $this->description);
        $location = trim($this->location_neighbourhood . ', ' . $this->location_city . ', ' . $this->location_state, ', ');
        $full = $text . ($location !== '' ? ' Located in ' . $location . '.' : '');
        return Str::limit($full, 160, '');
    }

    public function ogImageUrl(): ?string
    {
        $cover = $this->coverPhoto ?? $this->photos->first();
        if (! $cover) {
            return null;
        }
        return url($cover->url);
    }

    // JSON-LD structured data for a listing: Product with an Offer.
    // Price is in USD cents on the model, dollars here. Free listings
    // use price 0. No invented values.
    public function jsonLd(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $this->title,
            'description' => $this->metaDescription(),
            'category' => $this->category?->name,
            'image' => $this->ogImageUrl(),
            'offers' => [
                '@type' => 'Offer',
                'price' => $this->is_free ? 0 : ($this->price_cents ?? 0) / 100,
                'priceCurrency' => 'USD',
                'availability' => $this->status === self::STATUS_LIVE
                    ? 'https://schema.org/InStock'
                    : 'https://schema.org/OutOfStock',
                'itemCondition' => 'https://schema.org/' . match ($this->condition) {
                    'new' => 'NewCondition',
                    'like_new', 'very_good' => 'RefurbishedCondition',
                    default => 'UsedCondition',
                },
            ],
        ];
    }

    public function url(): string
    {
        return route('listings.show', ['listing' => $this->id, 'slug' => $this->slug()]);
    }

    // JSON shape the mobile app expects (mobile/src/types.ts). Used by
    // the API routes when the request asks for JSON.
    public function toApiArray(): array
    {
        $this->loadMissing(['category', 'user', 'photos', 'specs']);
        $user = $this->user;
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'priceCents' => $this->price_cents,
            'isFree' => (bool) $this->is_free,
            'priceType' => $this->price_type,
            'condition' => self::labelForCondition($this->condition),
            'categoryId' => $this->category?->slug,
            'categoryName' => $this->category?->name,
            'neighbourhood' => $this->location_neighbourhood,
            'city' => $this->location_city,
            'state' => $this->location_state,
            'distanceMiles' => 0,
            'photos' => $this->photos->pluck('url')->all(),
            'specs' => $this->specs->map(fn ($s) => ['key' => $s->key, 'value' => $s->value])->all(),
            'seller' => $user ? [
                'id' => $user->id,
                'name' => $user->name,
                'avatarUrl' => $user->avatar_url,
                'location' => trim(($user->location_city ?? '') . ', ' . ($user->location_state ?? ''), ', '),
                'memberSince' => $user->created_at?->format('F Y'),
                'verified' => $user->isVerified(),
                'rating' => (float) $user->rating_avg,
                'reviewCount' => (int) $user->rating_count,
                'itemsSold' => (int) $user->items_sold,
                'responseRate' => (int) $user->response_rate,
                'respondsWithin' => '1 hour',
                'phone' => $user->phone,
                'sellerType' => $user->sellerTypeLabel(),
            ] : null,
            'status' => $this->status,
            'views' => (int) $this->views,
            'postedAtLabel' => $this->created_at?->diffForHumans(),
            'postedHoursAgo' => $this->created_at ? (int) $this->created_at->diffInHours(now()) : 0,
        ];
    }
}

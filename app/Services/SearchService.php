<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Listing;

class SearchService
{
    // Chicago city centre, used as the default distance origin.
    public const CHICAGO_LAT = 41.8781;
    public const CHICAGO_LNG = -87.6298;

    public function search(array $filters): array
    {
        $query = Listing::live()->with(['category', 'user', 'coverPhoto']);

        // Listings from users blocked in either direction are hidden.
        if (! empty($filters['viewer_id'])) {
            $viewer = \App\Models\User::find($filters['viewer_id']);
            if ($viewer) {
                $blocked = app(\App\Services\BlockService::class)->blockedUserIdsFor($viewer);
                if ($blocked !== []) {
                    $query->whereNotIn('user_id', $blocked);
                }
            }
        }

        if (! empty($filters['q'])) {
            $term = strtolower(trim($filters['q']));
            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(title) LIKE ?', ['%' . $term . '%'])
                  ->orWhereRaw('LOWER(description) LIKE ?', ['%' . $term . '%']);
            });
        }

        if (! empty($filters['category'])) {
            $category = Category::where('slug', $filters['category'])->first();
            if ($category) {
                $ids = [$category->id];
                $ids = array_merge($ids, $category->children()->pluck('id')->all());
                $query->whereIn('category_id', $ids);
            }
        }

        if (! empty($filters['free_only'])) {
            $query->where('is_free', true);
        } else {
            if (isset($filters['min_price']) && $filters['min_price'] !== '') {
                $query->where('price_cents', '>=', (int) $filters['min_price'] * 100);
            }
            if (isset($filters['max_price']) && $filters['max_price'] !== '') {
                $query->where('price_cents', '<=', (int) $filters['max_price'] * 100);
            }
        }

        if (! empty($filters['condition']) && in_array($filters['condition'], Listing::CONDITIONS, true)) {
            $query->where('condition', $filters['condition']);
        }

        if (! empty($filters['seller_type'])) {
            if ($filters['seller_type'] === 'verified') {
                $query->whereHas('user', fn ($q) => $q->whereNotNull('verified_at'));
            } elseif (in_array($filters['seller_type'], ['private', 'business'], true)) {
                $query->whereHas('user', fn ($q) => $q->where('seller_type', $filters['seller_type']));
            }
        }

        if (! empty($filters['date_posted'])) {
            if ($filters['date_posted'] === '24h') {
                $query->where('created_at', '>=', now()->subDay());
            } elseif ($filters['date_posted'] === '7d') {
                $query->where('created_at', '>=', now()->subDays(7));
            }
        }

        if (! empty($filters['distance']) && is_numeric($filters['distance'])) {
            // Cast to int: SQLite compares a number with a bound float string
            // as text, and numbers sort before text, so a float binding would
            // make every distance test pass. Whole miles are all the UI offers.
            $miles = (int) $filters['distance'];
            $lat = self::CHICAGO_LAT;
            $lng = self::CHICAGO_LNG;
            // Haversine distance in miles. pi()/180 converts degrees to radians.
            // Listings without coordinates are kept out of a distance search.
            $haversine = '(3959 * acos(cos(' . $lat . ' * pi() / 180) * cos(latitude * pi() / 180) * cos(longitude * pi() / 180 - ' . $lng . ' * pi() / 180) + sin(' . $lat . ' * pi() / 180) * sin(latitude * pi() / 180)))';
            $query->whereNotNull('latitude')->whereNotNull('longitude');
            $query->whereRaw($haversine . ' <= ?', [$miles]);
        }

        $sort = $filters['sort'] ?? 'recommended';
        if ($sort === 'price_low') {
            $query->orderBy('price_cents');
        } elseif ($sort === 'price_high') {
            $query->orderByDesc('price_cents');
        } elseif ($sort === 'newest') {
            $query->latest();
        } else {
            $query->orderByDesc('is_featured')->orderByDesc('views')->latest();
        }

        $total = (clone $query)->count();
        $listings = $query->paginate(24)->withQueryString();

        return ['listings' => $listings, 'total' => $total];
    }
}

<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Listing;

class SearchService
{
    public function search(array $filters): array
    {
        $query = Listing::live()->with(['category', 'user', 'coverPhoto']);

        if (! empty($filters['q'])) {
            $term = $filters['q'];
            $term = strtolower($term);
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

        if (! empty($filters['condition'])) {
            $query->where('condition', $filters['condition']);
        }

        if (! empty($filters['seller_type'])) {
            if ($filters['seller_type'] === 'verified') {
                $query->whereHas('user', fn ($q) => $q->whereNotNull('verified_at'));
            }
        }

        if (! empty($filters['date_posted'])) {
            if ($filters['date_posted'] === '24h') {
                $query->where('created_at', '>=', now()->subDay());
            } elseif ($filters['date_posted'] === '7d') {
                $query->where('created_at', '>=', now()->subDays(7));
            }
        }

        $sort = $filters['sort'] ?? 'recommended';
        if ($sort === 'price_low') {
            $query->orderBy('price_cents');
        } elseif ($sort === 'price_high') {
            $query->orderByDesc('price_cents');
        } elseif ($sort === 'newest') {
            $query->latest();
        } else {
            $query->orderByDesc('views')->latest();
        }

        $total = (clone $query)->count();
        $listings = $query->paginate(24)->withQueryString();

        return ['listings' => $listings, 'total' => $total];
    }
}

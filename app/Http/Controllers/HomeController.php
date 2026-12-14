<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke()
    {
        // Phase 3: category counts and trending are cached for 5 minutes.
        // Counts still come from the database, never invented. Publishing
        // a listing only takes up to 5 minutes to show in a count.
        $categories = Cache::remember('home.categories', 300, function () {
            $cats = Category::whereNull('parent_id')->orderBy('sort_order')->get();
            foreach ($cats as $category) {
                $ids = [$category->id];
                $ids = array_merge($ids, $category->children()->pluck('id')->all());
                $category->live_count = Listing::live()->whereIn('category_id', $ids)->count();
            }
            return $cats;
        });
        $trending = Cache::remember('home.trending', 300, function () {
            return Listing::live()->with(['category', 'user', 'coverPhoto'])
                ->orderByDesc('views')->limit(8)->get();
        });
        $featured = Listing::live()->with(['category', 'user', 'coverPhoto'])
            ->where('is_featured', true)->orderByDesc('views')->limit(8)->get();
        if ($featured->isEmpty()) {
            $featured = Listing::live()->free()->with(['category', 'user', 'coverPhoto'])
                ->orderByDesc('views')->limit(8)->get();
        }
        $free = Listing::live()->free()->with(['category', 'user', 'coverPhoto'])
            ->latest()->limit(8)->get();
        $recent = Listing::live()->with(['category', 'user', 'coverPhoto'])
            ->latest()->limit(8)->get();

        return view('home.index', compact('categories', 'trending', 'featured', 'free', 'recent'));
    }
}

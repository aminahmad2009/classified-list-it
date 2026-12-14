<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        // Live counts include subcategory listings, and come from the database.
        foreach ($categories as $category) {
            $ids = [$category->id];
            $ids = array_merge($ids, $category->children()->pluck('id')->all());
            $category->live_count = Listing::live()->whereIn('category_id', $ids)->count();
        }
        $trending = Listing::live()->with(['category', 'user', 'coverPhoto'])
            ->orderByDesc('views')->limit(8)->get();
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

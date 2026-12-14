<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $trending = Listing::live()->with(['category', 'user', 'coverPhoto'])
            ->orderByDesc('views')->limit(8)->get();
        $free = Listing::live()->free()->with(['category', 'user', 'coverPhoto'])
            ->latest()->limit(8)->get();
        $recent = Listing::live()->with(['category', 'user', 'coverPhoto'])
            ->latest()->limit(8)->get();

        return view('home.index', compact('categories', 'trending', 'free', 'recent'));
    }
}

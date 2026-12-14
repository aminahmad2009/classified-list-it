<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\SearchService;
use Illuminate\Http\Request;

class BrowseController extends Controller
{
    public function index(Request $request, SearchService $search)
    {
        $filters = $request->only(['q', 'category', 'min_price', 'max_price', 'free_only', 'condition', 'seller_type', 'date_posted', 'distance', 'sort', 'view']);
        $result = $search->search($filters);
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $savedSearches = $request->user() ? $request->user()->savedSearches()->latest()->get() : collect();

        return view('browse.index', [
            'listings' => $result['listings'],
            'total' => $result['total'],
            'categories' => $categories,
            'filters' => $filters,
            'savedSearches' => $savedSearches,
        ]);
    }

    public function category(Request $request, Category $category, SearchService $search)
    {
        $filters = $request->only(['q', 'min_price', 'max_price', 'free_only', 'condition', 'seller_type', 'date_posted', 'distance', 'sort', 'view']);
        $filters['category'] = $category->slug;
        $result = $search->search($filters);
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $savedSearches = $request->user() ? $request->user()->savedSearches()->latest()->get() : collect();

        return view('browse.index', [
            'listings' => $result['listings'],
            'total' => $result['total'],
            'categories' => $categories,
            'filters' => $filters,
            'currentCategory' => $category,
            'savedSearches' => $savedSearches,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $tab = $request->query('tab', 'listings');
        $listings = $user->listings()->with(['category', 'coverPhoto'])->latest()->paginate(10);
        $drafts = $user->listings()->where('status', 'draft')->with(['category', 'coverPhoto'])->latest()->get();
        $activeCount = $user->listings()->where('status', 'live')->count();
        $draftCount = $user->listings()->where('status', 'draft')->count();
        $soldCount = $user->listings()->where('status', 'sold')->count();
        $favourites = $user->favourites()->with(['listing.category', 'listing.coverPhoto', 'listing.user'])->latest()->paginate(10);
        $savedSearches = $user->savedSearches()->latest()->get();
        $reviews = $user->reviewsReceived()->with(['reviewer', 'listing'])->latest()->limit(10)->get();

        return view('profile.index', compact(
            'user', 'tab', 'listings', 'drafts', 'activeCount', 'draftCount',
            'soldCount', 'favourites', 'savedSearches', 'reviews'
        ));
    }
}

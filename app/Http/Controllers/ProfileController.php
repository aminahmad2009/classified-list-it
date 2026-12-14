<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $user->loadCount(['listings']);
        $listings = $user->listings()->with(['category', 'coverPhoto'])->latest()->paginate(10);
        $favourites = $user->favourites()->with(['listing.category', 'listing.coverPhoto'])->latest()->paginate(10);
        $savedSearches = $user->savedSearches()->latest()->get();

        return view('profile.index', compact('user', 'listings', 'favourites', 'savedSearches'));
    }
}

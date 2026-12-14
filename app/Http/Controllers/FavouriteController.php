<?php

namespace App\Http\Controllers;

use App\Models\Favourite;
use App\Models\Listing;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function index(Request $request)
    {
        $favourites = $request->user()->favourites()
            ->with(['listing.category', 'listing.coverPhoto', 'listing.user'])
            ->latest()->paginate(20);

        return view('favourites.index', compact('favourites'));
    }

    public function store(Request $request, Listing $listing)
    {
        Favourite::firstOrCreate(['user_id' => $request->user()->id, 'listing_id' => $listing->id]);
        return back()->with('status', 'Saved to favourites.');
    }

    public function destroy(Request $request, Listing $listing)
    {
        Favourite::where('user_id', $request->user()->id)->where('listing_id', $listing->id)->delete();
        return back()->with('status', 'Removed from favourites.');
    }
}

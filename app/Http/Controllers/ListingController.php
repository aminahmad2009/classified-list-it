<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function show(Request $request, Listing $listing, $slug = null)
    {
        if ($listing->status !== Listing::STATUS_LIVE && ! $request->user()?->can('view', $listing)) {
            abort(404);
        }
        $listing->increment('views');
        $listing->load(['category', 'user', 'photos', 'specs', 'favourites']);

        return view('listings.show', compact('listing'));
    }

    public function report(Request $request, Listing $listing)
    {
        $data = $request->validate(['reason' => 'required|string|max:500']);
        Report::create([
            'reporter_id' => $request->user()->id,
            'listing_id' => $listing->id,
            'reason' => $data['reason'],
            'status' => Report::STATUS_OPEN,
        ]);

        return back()->with('status', 'Thanks. This listing has been reported and will be reviewed.');
    }
}

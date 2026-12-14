<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use App\Services\ChatService;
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
        $isFavourite = $request->user()
            ? $listing->favourites->contains('user_id', $request->user()->id)
            : false;
        $related = Listing::live()->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->orderByDesc('views')->limit(4)->get();

        return view('listings.show', compact('listing', 'isFavourite', 'related'));
    }

    public function offer(Request $request, Listing $listing, ChatService $chatService)
    {
        $data = $request->validate([
            'offer_dollars' => 'required|numeric|min:0|max:1000000',
            'body' => 'nullable|string|max:2000',
        ]);
        $user = $request->user();
        if ($user->id === $listing->user_id) {
            return back()->with('status', 'You cannot make an offer on your own listing.');
        }
        $chat = $chatService->findOrCreate($listing, $user);
        $offerCents = (int) round((float) $data['offer_dollars'] * 100);
        $body = $data['body'] ?? ('I would like to offer $' . number_format($data['offer_dollars']) . ' for this item.');
        $chatService->send($chat, $user, $body, $offerCents);

        return redirect()->route('messages.show', $chat)->with('status', 'Offer sent to the seller.');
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

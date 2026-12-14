<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use App\Services\BlockService;
use App\Services\ChatService;
use App\Services\OfferService;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function show(Request $request, Listing $listing, $slug = null, BlockService $blocks)
    {
        if ($listing->status !== Listing::STATUS_LIVE && ! $request->user()?->can('view', $listing)) {
            abort(404);
        }
        if ($request->user() && $request->user()->id !== $listing->user_id
            && $blocks->isBlockedBetween($request->user(), $listing->user)) {
            abort(404);
        }
        $listing->increment('views');
        $listing->load(['category', 'user', 'photos', 'specs', 'favourites']);
        if ($request->expectsJson()) {
            return response()->json($listing->toApiArray());
        }
        $isFavourite = $request->user()
            ? $listing->favourites->contains('user_id', $request->user()->id)
            : false;
        $related = Listing::live()->with(['category', 'user', 'coverPhoto'])
            ->where('category_id', $listing->category_id)
            ->where('id', '!=', $listing->id)
            ->orderByDesc('views')->limit(4)->get();

        return view('listings.show', [
            'listing' => $listing,
            'isFavourite' => $isFavourite,
            'related' => $related,
            'title' => $listing->metaTitle(),
            'description' => $listing->metaDescription(),
            'ogImage' => $listing->ogImageUrl(),
            'ogType' => 'product',
            'canonical' => $listing->url(),
            'jsonLd' => $listing->jsonLd(),
            'breadcrumbs' => [
                ['label' => 'Home', 'url' => route('home')],
                ['label' => $listing->category->name, 'url' => route('browse.category', $listing->category)],
                ['label' => $listing->title, 'url' => $listing->url()],
            ],
        ]);
    }

    public function offer(Request $request, Listing $listing, OfferService $offers)
    {
        $data = $request->validate([
            'offer_dollars' => 'required|numeric|min:0.01|max:1000000',
            'body' => 'nullable|string|max:2000',
        ]);
        $user = $request->user();
        if ($user->id === $listing->user_id) {
            return back()->with('status', 'You cannot make an offer on your own listing.');
        }
        try {
            $chat = app(ChatService::class)->findOrCreate($listing, $user);
            $offers->create($chat, $user, (int) round((float) $data['offer_dollars'] * 100), $data['body'] ?? null);
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }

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

    public function reportUser(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('status', 'You cannot report yourself.');
        }
        $data = $request->validate(['reason' => 'required|string|max:500']);
        Report::create([
            'reporter_id' => $request->user()->id,
            'reported_user_id' => $user->id,
            'reason' => $data['reason'],
            'status' => Report::STATUS_OPEN,
        ]);

        return back()->with('status', 'Thanks. This user has been reported and will be reviewed.');
    }
}

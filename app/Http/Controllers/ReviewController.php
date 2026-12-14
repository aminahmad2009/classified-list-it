<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ReviewService;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, User $seller, ReviewService $reviews)
    {
        $data = $request->validate([
            'listing_id' => 'nullable|integer|exists:listings,id',
            'rating' => 'required|integer|min:1|max:5',
            'body' => 'nullable|string|max:2000',
        ]);
        $listing = ! empty($data['listing_id']) ? \App\Models\Listing::find($data['listing_id']) : null;
        try {
            $reviews->leave($request->user(), $seller, $listing, (int) $data['rating'], $data['body'] ?? null);
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }
        return back()->with('status', 'Thanks. Your review was saved.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Services\OfferService;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function accept(Request $request, Offer $offer, OfferService $offers)
    {
        try {
            $offers->accept($offer, $request->user());
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }
        return back()->with('status', 'Offer accepted. The listing is reserved for the buyer.');
    }

    public function decline(Request $request, Offer $offer, OfferService $offers)
    {
        try {
            $offers->decline($offer, $request->user());
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }
        return back()->with('status', 'Offer declined.');
    }

    public function counter(Request $request, Offer $offer, OfferService $offers)
    {
        $data = $request->validate([
            'amount_dollars' => 'required|numeric|min:0.01|max:1000000',
            'body' => 'nullable|string|max:2000',
        ]);
        try {
            $offers->counter($offer, $request->user(), (int) round((float) $data['amount_dollars'] * 100), $data['body'] ?? null);
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }
        return back()->with('status', 'Counter-offer sent.');
    }

    public function withdraw(Request $request, Offer $offer, OfferService $offers)
    {
        try {
            $offers->withdraw($offer, $request->user());
        } catch (\DomainException $e) {
            return back()->with('status', $e->getMessage());
        }
        return back()->with('status', 'Offer withdrawn.');
    }
}

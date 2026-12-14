<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Services\PhotoService;
use Illuminate\Http\Request;

class ApiPhotoController extends Controller
{
    // POST /api/listings/{id}/photos - the endpoint the mobile app needs.
    // Sanctum auth, owner only, JPG/PNG up to 10MB, max 10 photos per listing.
    // Files go to the photos disk (S3-compatible when configured, local
    // disk in dev). Thumbnails are made by ProcessPhoto with Intervention
    // Image when a driver is available.
    public function store(Request $request, Listing $listing, PhotoService $photos)
    {
        $this->authorize('update', $listing);
        $data = $request->validate([
            'photo' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'photos' => 'nullable|array|min:1|max:10',
            'photos.*' => 'nullable|file|mimes:jpg,jpeg,png|max:10240',
            'cover_index' => 'nullable|integer|min:0|max:9',
        ]);
        // Mobile sends one file as `photo`; batch clients send `photos`.
        $files = $data['photos'] ?? ($request->file('photo') ? [$request->file('photo')] : []);
        if ($files === []) {
            return response()->json(['message' => 'A photo is required.'], 422);
        }
        if ($listing->photos()->count() + count($files) > 10) {
            return response()->json(['message' => 'A listing can have at most 10 photos.'], 422);
        }
        $stored = $photos->storeForListing($listing, $files);
        if (isset($data['cover_index'], $stored[$data['cover_index']])) {
            $photos->setCover($listing, $stored[$data['cover_index']]->id);
        }
        return response()->json([
            'listing_id' => $listing->id,
            'photos' => $listing->photos()->orderBy('sort_order')->get()->map(fn ($p) => [
                'id' => $p->id,
                'url' => $p->url,
                'thumb_url' => $p->thumb_url,
                'is_cover' => (bool) $p->is_cover,
                'sort_order' => $p->sort_order,
            ]),
        ], 201);
    }
}

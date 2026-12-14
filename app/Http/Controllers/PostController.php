<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreListingRequest;
use App\Models\Category;
use App\Models\Listing;
use App\Services\PhotoService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function create()
    {
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $subcategories = Category::whereNotNull('parent_id')->orderBy('sort_order')->get();
        return view('post.create', compact('categories', 'subcategories'));
    }

    public function store(StoreListingRequest $request, PhotoService $photos)
    {
        // A new listing is always a draft first. It goes live only from the
        // review step, so a listing is never public before the seller checks it.
        $data = $request->listingData();
        $data['user_id'] = $request->user()->id;
        $data['status'] = Listing::STATUS_DRAFT;
        $data['location_city'] = $data['location_city'] ?? 'Chicago';
        $data['location_state'] = $data['location_state'] ?? 'IL';
        $data['contact_method'] = $data['contact_method'] ?? 'chat_and_phone';

        $listing = Listing::create($data);
        $this->saveSpecs($listing, $request->input('specs', []));
        $stored = $photos->storeForListing($listing, $request->file('photos', []));
        $cover = (int) $request->input('cover_index', 0);
        if (isset($stored[$cover])) {
            $photos->setCover($listing, $stored[$cover]->id);
        }

        if ($request->expectsJson()) {
            return response()->json($listing->fresh()->toApiArray(), 201);
        }

        if ($request->input('action') === 'draft') {
            return redirect()->route('profile.index')->with('status', 'Draft saved. Publish it from your profile when you are ready.');
        }

        return redirect()->route('post.review', $listing)->with('status', 'Listing created. Review it before it goes live.');
    }

    public function review(Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->load(['category', 'photos', 'specs', 'user']);
        return view('post.review', compact('listing'));
    }

    public function publish(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->update(['status' => Listing::STATUS_LIVE]);
        app(\App\Services\NotificationService::class)->alertForListing($listing->fresh());
        if ($request->expectsJson()) {
            return response()->json($listing->fresh()->toApiArray());
        }
        return redirect()->route('listings.show', ['listing' => $listing->id, 'slug' => $listing->slug()])
            ->with('status', 'Your listing is now live.');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->load(['photos', 'specs']);
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        $subcategories = Category::whereNotNull('parent_id')->orderBy('sort_order')->get();
        return view('post.edit', compact('listing', 'categories', 'subcategories'));
    }

    public function update(StoreListingRequest $request, Listing $listing, PhotoService $photos)
    {
        $this->authorize('update', $listing);
        $listing->update($request->listingData());
        $this->saveSpecs($listing, $request->input('specs', []));
        $photos->storeForListing($listing, $request->file('photos', []));
        if ($request->filled('cover_photo_id')) {
            $photos->setCover($listing, (int) $request->input('cover_photo_id'));
        }
        if ($request->filled('photo_order')) {
            $photos->reorder($listing, (array) $request->input('photo_order'));
        }
        return redirect()->route('listings.show', ['listing' => $listing->id, 'slug' => $listing->slug()])
            ->with('status', 'Listing updated.');
    }

    public function destroy(Listing $listing)
    {
        $this->authorize('delete', $listing);
        $listing->delete();
        return redirect()->route('profile.index')->with('status', 'Listing deleted.');
    }

    public function markSold(Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->update(['status' => Listing::STATUS_SOLD]);
        $seller = $listing->user;
        $seller->increment('items_sold');
        app(\App\Services\VerificationService::class)->refresh($seller->fresh());
        return back()->with('status', 'Listing marked as sold.');
    }

    public function promote(Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->update(['is_featured' => true]);
        return back()->with('status', 'Listing promoted. It will appear in Featured Free Items and at the top of browse.');
    }

    public function setCover(Request $request, Listing $listing, int $photo, PhotoService $photos)
    {
        $this->authorize('update', $listing);
        $photos->setCover($listing, $photo);
        return back()->with('status', 'Cover photo updated.');
    }

    public function deletePhoto(Request $request, Listing $listing, int $photo, PhotoService $photos)
    {
        $this->authorize('update', $listing);
        $photos->deletePhoto($listing, $photo);
        return back()->with('status', 'Photo removed.');
    }

    protected function saveSpecs(Listing $listing, array $specs): void
    {
        $rows = [];
        foreach ($specs as $spec) {
            if (! empty($spec['key']) && ! empty($spec['value'])) {
                $rows[] = ['key' => trim($spec['key']), 'value' => trim($spec['value'])];
            }
        }
        if ($rows === []) {
            return;
        }
        $listing->specs()->delete();
        foreach ($rows as $row) {
            $listing->specs()->create($row);
        }
    }
}

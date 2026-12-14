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
        return view('post.create', compact('categories'));
    }

    public function store(StoreListingRequest $request, PhotoService $photos)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['status'] = $request->input('action') === 'draft' ? Listing::STATUS_DRAFT : Listing::STATUS_LIVE;

        $listing = Listing::create($data);
        $photos->storeForListing($listing, $request->file('photos', []));

        if ($data['status'] === Listing::STATUS_DRAFT) {
            return redirect()->route('profile.index')->with('status', 'Draft saved.');
        }

        return redirect()->route('post.review', $listing)->with('status', 'Listing created. Review it before it goes live.');
    }

    public function review(Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->load(['category', 'photos', 'specs']);
        return view('post.review', compact('listing'));
    }

    public function publish(Request $request, Listing $listing)
    {
        $this->authorize('update', $listing);
        $listing->update(['status' => Listing::STATUS_LIVE]);
        return redirect()->route('listings.show', ['listing' => $listing->id, 'slug' => $listing->slug()])
            ->with('status', 'Your listing is now live.');
    }

    public function edit(Listing $listing)
    {
        $this->authorize('update', $listing);
        $categories = Category::whereNull('parent_id')->orderBy('sort_order')->get();
        return view('post.edit', compact('listing', 'categories'));
    }

    public function update(StoreListingRequest $request, Listing $listing, PhotoService $photos)
    {
        $this->authorize('update', $listing);
        $listing->update($request->validated());
        $photos->storeForListing($listing, $request->file('photos', []));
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
        return back()->with('status', 'Listing marked as sold.');
    }
}

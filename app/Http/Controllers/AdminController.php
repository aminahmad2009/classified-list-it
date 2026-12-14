<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index', [
            'listingsCount' => Listing::count(),
            'liveCount' => Listing::where('status', Listing::STATUS_LIVE)->count(),
            'usersCount' => User::count(),
            'reportsOpen' => Report::where('status', Report::STATUS_OPEN)->count(),
            'flagged' => Listing::where('status', Listing::STATUS_FLAGGED)->with(['user', 'category'])->latest()->limit(10)->get(),
            'listings' => Listing::with(['user', 'category'])->latest()->paginate(20),
            'users' => User::latest()->limit(20)->get(),
            'reports' => Report::with(['reporter', 'listing'])->where('status', Report::STATUS_OPEN)->latest()->limit(20)->get(),
            'categories' => Category::withCount('listings')->orderBy('sort_order')->get(),
            'featured' => Listing::where('is_featured', true)->with(['user', 'category'])->latest()->limit(10)->get(),
        ]);
    }

    public function flag(Request $request, Listing $listing)
    {
        $listing->update(['status' => Listing::STATUS_FLAGGED]);
        return back()->with('status', 'Listing flagged and hidden from browse.');
    }

    public function approve(Request $request, Listing $listing)
    {
        $listing->update(['status' => Listing::STATUS_LIVE]);
        return back()->with('status', 'Listing approved and live.');
    }

    public function toggleFeatured(Request $request, Listing $listing)
    {
        $listing->update(['is_featured' => ! $listing->is_featured]);
        return back()->with('status', $listing->is_featured ? 'Listing is now featured.' : 'Listing is no longer featured.');
    }

    public function resolveReport(Request $request, Report $report)
    {
        $report->update(['status' => Report::STATUS_REVIEWED]);
        return back()->with('status', 'Report marked as reviewed.');
    }
}

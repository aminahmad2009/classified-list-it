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
            'usersCount' => User::count(),
            'reportsOpen' => Report::where('status', Report::STATUS_OPEN)->count(),
            'flagged' => Listing::where('status', Listing::STATUS_FLAGGED)->latest()->limit(10)->get(),
            'reports' => Report::with(['reporter', 'listing'])->where('status', Report::STATUS_OPEN)->latest()->limit(20)->get(),
            'categories' => Category::orderBy('sort_order')->get(),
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

    public function resolveReport(Request $request, Report $report)
    {
        $report->update(['status' => Report::STATUS_REVIEWED]);
        return back()->with('status', 'Report marked as reviewed.');
    }
}

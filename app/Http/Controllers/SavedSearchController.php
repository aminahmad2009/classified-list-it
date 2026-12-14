<?php

namespace App\Http\Controllers;

use App\Models\SavedSearch;
use Illuminate\Http\Request;

class SavedSearchController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate(['query' => 'nullable|string|max:255', 'filters' => 'nullable|array']);
        SavedSearch::create(['user_id' => $request->user()->id, 'query' => $data['query'] ?? null, 'filters' => $data['filters'] ?? []]);
        return back()->with('status', 'Search saved. You will find it in your profile.');
    }

    public function destroy(Request $request, SavedSearch $savedSearch)
    {
        if ($savedSearch->user_id !== $request->user()->id) {
            abort(403);
        }
        $savedSearch->delete();
        return back()->with('status', 'Saved search removed.');
    }
}

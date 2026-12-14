<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\BlockService;
use Illuminate\Http\Request;

class BlockController extends Controller
{
    public function store(Request $request, User $user, BlockService $blocks)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('status', 'You cannot block yourself.');
        }
        $blocks->block($request->user(), $user);
        return back()->with('status', $user->name . ' is blocked. You will not see their listings or messages.');
    }

    public function destroy(Request $request, User $user, BlockService $blocks)
    {
        $blocks->unblock($request->user(), $user);
        return back()->with('status', $user->name . ' is unblocked.');
    }
}

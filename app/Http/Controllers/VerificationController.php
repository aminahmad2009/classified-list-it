<?php

namespace App\Http\Controllers;

use App\Models\VerificationRequest;
use App\Services\VerificationService;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function show(Request $request, VerificationService $verification)
    {
        $user = $request->user();
        $result = $verification->evaluate($user);
        $requestModel = $user->verificationRequests()->latest()->first();
        return view('profile.verification', compact('user', 'result', 'requestModel'));
    }

    public function requestReview(Request $request, VerificationService $verification)
    {
        $data = $request->validate(['notes' => 'nullable|string|max:1000']);
        $verification->requestManualReview($request->user(), $data['notes'] ?? null);
        return back()->with('status', 'Verification request sent. An admin will review it.');
    }
}

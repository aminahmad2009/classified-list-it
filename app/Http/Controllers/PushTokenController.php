<?php

namespace App\Http\Controllers;

use App\Services\PushNotificationService;
use Illuminate\Http\Request;

class PushTokenController extends Controller
{
    // POST /api/push-tokens - register an Expo push token for the signed
    // in user. Throttled: a device registers once, not on every launch.
    public function store(Request $request, PushNotificationService $push)
    {
        $data = $request->validate([
            'token' => 'required|string|max:255',
            'platform' => 'nullable|string|in:ios,android',
            'device_name' => 'nullable|string|max:100',
        ]);
        try {
            $token = $push->registerToken(
                $request->user(),
                $data['token'],
                $data['platform'] ?? null,
                $data['device_name'] ?? null,
            );
        } catch (\DomainException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
        return response()->json([
            'id' => $token->id,
            'token' => $token->token,
            'platform' => $token->platform,
        ], 201);
    }

    // DELETE /api/push-tokens - unregister a token, e.g. on logout.
    public function destroy(Request $request, PushNotificationService $push)
    {
        $data = $request->validate(['token' => 'required|string|max:255']);
        $deleted = $push->unregisterToken($request->user(), $data['token']);
        return response()->json(['deleted' => $deleted]);
    }
}

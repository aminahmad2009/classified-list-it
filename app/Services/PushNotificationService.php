<?php

namespace App\Services;

use App\Models\ExpoPushToken;
use App\Models\User;
use Illuminate\Support\Facades\Http;

class PushNotificationService
{
    // Expo Push is the default provider for Phase 3. It needs no server
    // credential of its own: the Expo push service accepts a plain POST
    // with the token. Firebase Cloud Messaging and OneSignal are the
    // alternatives, documented in docs/08-launch-checklist.md, and both
    // would need server credentials that Amin must supply. Nothing here
    // invents a credential.
    public const EXPO_PUSH_URL = 'https://exp.host/--/api/v2/push/send';

    public function isEnabled(): bool
    {
        return (bool) config('services.expo_push.enabled', false);
    }

    // An Expo push token always looks like ExponentPushToken[...].
    // Anything else is rejected so a mistyped device id never leaves
    // the server and never counts as a registered device.
    public function isValidToken(string $token): bool
    {
        return (bool) preg_match('/^ExponentPushToken\[[A-Za-z0-9_-]+\]$/', trim($token));
    }

    public function registerToken(User $user, string $token, ?string $platform = null, ?string $deviceName = null): ExpoPushToken
    {
        $token = trim($token);
        if (! $this->isValidToken($token)) {
            throw new \DomainException('That is not a valid Expo push token.');
        }
        return ExpoPushToken::updateOrCreate(
            ['user_id' => $user->id, 'token' => $token],
            ['platform' => $platform, 'device_name' => $deviceName, 'last_used_at' => now()],
        );
    }

    public function unregisterToken(User $user, string $token): int
    {
        return ExpoPushToken::where('user_id', $user->id)
            ->where('token', trim($token))
            ->delete();
    }

    // Send one push to every registered token of a user. Returns how many
    // tokens were sent to. Returns 0 with no HTTP call when push is
    // disabled or the user has no tokens, so tests and local dev never
    // touch the Expo service by accident.
    public function sendToUser(User $user, string $title, string $body, array $data = []): int
    {
        $tokens = ExpoPushToken::where('user_id', $user->id)->pluck('token')->all();
        if ($tokens === [] || ! $this->isEnabled()) {
            return 0;
        }
        $messages = array_map(fn ($token) => [
            'to' => $token,
            'title' => $title,
            'body' => $body,
            'data' => $data,
            'sound' => 'default',
        ], $tokens);
        $sent = 0;
        foreach (array_chunk($messages, 100) as $chunk) {
            try {
                $response = Http::timeout(10)
                    ->acceptJson()
                    ->post(self::EXPO_PUSH_URL, $chunk);
            } catch (\Throwable) {
                return $sent;
            }
            if (! $response->successful()) {
                continue;
            }
            $receipts = $response->json('data', []);
            foreach ($chunk as $index => $message) {
                $receipt = $receipts[$index] ?? null;
                if (is_array($receipt) && ($receipt['status'] ?? null) === 'error'
                    && ($receipt['details']['error'] ?? null) === 'DeviceNotRegistered') {
                    ExpoPushToken::where('user_id', $user->id)
                        ->where('token', $message['to'])
                        ->delete();
                    continue;
                }
                $sent++;
            }
        }
        ExpoPushToken::where('user_id', $user->id)->update(['last_used_at' => now()]);
        return $sent;
    }

    // Push for a Phase 2 database notification record. The notification
    // data already carries title, body, chat_id and listing_id, so the
    // push opens the same screen the in-app notification opens.
    public function sendForNotification(User $user, $notification): int
    {
        $data = $notification->data ?? [];
        return $this->sendToUser(
            $user,
            (string) ($data['title'] ?? 'ListIt'),
            (string) ($data['body'] ?? ''),
            array_filter([
                'chat_id' => $data['chat_id'] ?? null,
                'listing_id' => $data['listing_id'] ?? null,
                'kind' => $data['kind'] ?? null,
            ], fn ($value) => $value !== null),
        );
    }
}

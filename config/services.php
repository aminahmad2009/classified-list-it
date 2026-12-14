<?php

return [
    'postmark' => ['token' => env('POSTMARK_TOKEN')],
    'ses' => ['key' => env('AWS_ACCESS_KEY_ID'), 'secret' => env('AWS_SECRET_ACCESS_KEY'), 'region' => env('AWS_DEFAULT_REGION', 'us-east-1')],
    // Expo Push, Phase 3. No server credential is needed: the Expo push
    // service takes a plain POST with the token. Keep it disabled until
    // Amin turns it on for staging or production. Firebase and OneSignal
    // would need server credentials; see docs/08-launch-checklist.md.
    'expo_push' => [
        'enabled' => (bool) env('EXPO_PUSH_ENABLED', false),
        'url' => env('EXPO_PUSH_URL', 'https://exp.host/--/api/v2/push/send'),
    ],
    'listit' => [
        'photo_max_mb' => (int) env('LISTIT_PHOTO_MAX_MB', 10),
        'photos_per_listing' => (int) env('LISTIT_PHOTOS_PER_LISTING', 10),
        'default_city' => env('LISTIT_DEFAULT_CITY', 'Chicago'),
        'default_state' => env('LISTIT_DEFAULT_STATE', 'IL'),
        'default_distance_miles' => (int) env('LISTIT_DEFAULT_DISTANCE_MILES', 15),
    ],
];

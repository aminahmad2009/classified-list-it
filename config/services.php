<?php

return [
    'postmark' => ['token' => env('POSTMARK_TOKEN')],
    'ses' => ['key' => env('AWS_ACCESS_KEY_ID'), 'secret' => env('AWS_SECRET_ACCESS_KEY'), 'region' => env('AWS_DEFAULT_REGION', 'us-east-1')],
    'listit' => [
        'photo_max_mb' => (int) env('LISTIT_PHOTO_MAX_MB', 10),
        'photos_per_listing' => (int) env('LISTIT_PHOTOS_PER_LISTING', 10),
        'default_city' => env('LISTIT_DEFAULT_CITY', 'Chicago'),
        'default_state' => env('LISTIT_DEFAULT_STATE', 'IL'),
        'default_distance_miles' => (int) env('LISTIT_DEFAULT_DISTANCE_MILES', 15),
    ],
];

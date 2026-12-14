<?php

use App\Http\Controllers\ApiPhotoController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PushTokenController;
use Illuminate\Support\Facades\Route;

// API for the mobile app. Same controllers, same rules, same auth.
// No separate backend: these routes live in the same Laravel app.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/browse', [BrowseController::class, 'index']);
    Route::get('/listing/{listing}', [ListingController::class, 'show']);
    Route::post('/post', [PostController::class, 'store']);
    Route::post('/post/{listing}/publish', [PostController::class, 'publish']);
    Route::post('/listings/{listing}/photos', [ApiPhotoController::class, 'store']);
    Route::get('/messages', [ChatController::class, 'apiIndex']);
    Route::get('/messages/{chat}', [ChatController::class, 'apiShow']);
    Route::post('/messages/{chat}', [ChatController::class, 'send'])->middleware('throttle:120,1');
    Route::post('/messages/{chat}/typing', [ChatController::class, 'typing'])->middleware('throttle:60,1');
    Route::post('/offers/{offer}/accept', [OfferController::class, 'accept'])->middleware('throttle:30,1');
    Route::post('/offers/{offer}/decline', [OfferController::class, 'decline'])->middleware('throttle:30,1');
    Route::post('/offers/{offer}/counter', [OfferController::class, 'counter'])->middleware('throttle:30,1');
    Route::post('/offers/{offer}/withdraw', [OfferController::class, 'withdraw'])->middleware('throttle:30,1');
    Route::get('/notifications', [NotificationController::class, 'apiIndex']);
    // Phase 3: Expo Push tokens. A device registers once, not on every launch.
    Route::post('/push-tokens', [PushTokenController::class, 'store'])->middleware('throttle:10,1');
    Route::delete('/push-tokens', [PushTokenController::class, 'destroy'])->middleware('throttle:10,1');
});

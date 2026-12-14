<?php

use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// API for the future mobile app. Same controllers, same rules, same auth.
// No separate backend: these routes live in the same Laravel app.
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/browse', [BrowseController::class, 'index']);
    Route::get('/listing/{listing}', [ListingController::class, 'show']);
    Route::post('/post', [PostController::class, 'store']);
    Route::get('/messages', [ChatController::class, 'index']);
    Route::post('/messages/{chat}', [ChatController::class, 'send']);
});

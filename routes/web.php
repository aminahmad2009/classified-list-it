<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SavedSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/browse', [BrowseController::class, 'index'])->name('browse.index');
Route::get('/browse/{category:slug}', [BrowseController::class, 'category'])->name('browse.category');
Route::get('/listing/{listing}-{slug?}', [ListingController::class, 'show'])->name('listings.show');

Route::middleware('auth')->group(function () {
    Route::get('/post', [PostController::class, 'create'])->name('post.create');
    Route::post('/post', [PostController::class, 'store'])->name('post.store');
    Route::get('/post/{listing}/review', [PostController::class, 'review'])->name('post.review');
    Route::post('/post/{listing}/publish', [PostController::class, 'publish'])->name('post.publish');
    Route::get('/post/{listing}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::put('/post/{listing}', [PostController::class, 'update'])->name('post.update');
    Route::delete('/post/{listing}', [PostController::class, 'destroy'])->name('post.destroy');
    Route::post('/post/{listing}/mark-sold', [PostController::class, 'markSold'])->name('post.mark-sold');

    Route::get('/messages', [ChatController::class, 'index'])->name('messages.index');
    Route::get('/messages/{chat}', [ChatController::class, 'show'])->name('messages.show');
    Route::post('/messages/{chat}', [ChatController::class, 'send'])->name('messages.send');
    Route::post('/listing/{listing}/chat', [ChatController::class, 'start'])->name('messages.start');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');
    Route::post('/favourites/{listing}', [FavouriteController::class, 'store'])->name('favourites.store');
    Route::delete('/favourites/{listing}', [FavouriteController::class, 'destroy'])->name('favourites.destroy');

    Route::post('/saved-searches', [SavedSearchController::class, 'store'])->name('saved-searches.store');
    Route::delete('/saved-searches/{savedSearch}', [SavedSearchController::class, 'destroy'])->name('saved-searches.destroy');

    Route::post('/listing/{listing}/report', [ListingController::class, 'report'])->name('listings.report');
});

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/listings/{listing}/flag', [AdminController::class, 'flag'])->name('admin.listings.flag');
    Route::post('/admin/listings/{listing}/approve', [AdminController::class, 'approve'])->name('admin.listings.approve');
    Route::post('/admin/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('admin.reports.resolve');
});

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlockController;
use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FavouriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SavedSearchController;
use App\Http\Controllers\StaticPageController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/about', [StaticPageController::class, 'about'])->name('about');
Route::get('/safety', [StaticPageController::class, 'safety'])->name('safety');
Route::get('/help', [StaticPageController::class, 'help'])->name('help');
Route::get('/terms', [StaticPageController::class, 'terms'])->name('terms');
Route::get('/privacy', [StaticPageController::class, 'privacy'])->name('privacy');
Route::get('/robots.txt', [StaticPageController::class, 'robots'])->name('robots');
Route::get('/sitemap.xml', [StaticPageController::class, 'sitemap'])->name('sitemap');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.store');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/browse', [BrowseController::class, 'index'])->name('browse.index');
Route::get('/browse/{category:slug}', [BrowseController::class, 'category'])->name('browse.category');
Route::get('/listing/{listing}-{slug?}', [ListingController::class, 'show'])->name('listings.show');
Route::get('/users/{user}', [ProfileController::class, 'show'])->name('users.show');

Route::middleware('auth')->group(function () {
    Route::get('/post', [PostController::class, 'create'])->name('post.create');
    Route::post('/post', [PostController::class, 'store'])->middleware('throttle:60,1')->name('post.store');
    Route::get('/post/{listing}/review', [PostController::class, 'review'])->name('post.review');
    Route::post('/post/{listing}/publish', [PostController::class, 'publish'])->name('post.publish');
    Route::get('/post/{listing}/edit', [PostController::class, 'edit'])->name('post.edit');
    Route::put('/post/{listing}', [PostController::class, 'update'])->middleware('throttle:60,1')->name('post.update');
    Route::delete('/post/{listing}', [PostController::class, 'destroy'])->name('post.destroy');
    Route::post('/post/{listing}/mark-sold', [PostController::class, 'markSold'])->name('post.mark-sold');
    Route::post('/post/{listing}/promote', [PostController::class, 'promote'])->name('post.promote');
    Route::post('/post/{listing}/photos/{photo}/cover', [PostController::class, 'setCover'])->name('post.photos.cover');
    Route::delete('/post/{listing}/photos/{photo}', [PostController::class, 'deletePhoto'])->name('post.photos.destroy');

    Route::get('/messages', [ChatController::class, 'index'])->name('messages.index');
    Route::get('/messages/{chat}', [ChatController::class, 'show'])->name('messages.show');
    Route::post('/messages/{chat}', [ChatController::class, 'send'])->middleware('throttle:120,1')->name('messages.send');
    Route::post('/messages/{chat}/typing', [ChatController::class, 'typing'])->middleware('throttle:60,1')->name('messages.typing');
    Route::post('/listing/{listing}/chat', [ChatController::class, 'start'])->name('messages.start');
    Route::post('/listing/{listing}/offer', [ListingController::class, 'offer'])->middleware('throttle:30,1')->name('listings.offer');

    Route::post('/offers/{offer}/accept', [OfferController::class, 'accept'])->middleware('throttle:30,1')->name('offers.accept');
    Route::post('/offers/{offer}/decline', [OfferController::class, 'decline'])->middleware('throttle:30,1')->name('offers.decline');
    Route::post('/offers/{offer}/counter', [OfferController::class, 'counter'])->middleware('throttle:30,1')->name('offers.counter');
    Route::post('/offers/{offer}/withdraw', [OfferController::class, 'withdraw'])->middleware('throttle:30,1')->name('offers.withdraw');

    Route::post('/users/{user}/block', [BlockController::class, 'store'])->middleware('throttle:30,1')->name('users.block');
    Route::delete('/users/{user}/block', [BlockController::class, 'destroy'])->name('users.unblock');
    Route::post('/users/{user}/report', [ListingController::class, 'reportUser'])->middleware('throttle:30,1')->name('users.report');
    Route::post('/users/{seller}/reviews', [ReviewController::class, 'store'])->middleware('throttle:30,1')->name('users.reviews.store');

    Route::get('/profile/verification', [VerificationController::class, 'show'])->name('profile.verification');
    Route::post('/profile/verification/request', [VerificationController::class, 'requestReview'])->middleware('throttle:10,1')->name('profile.verification.request');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/favourites', [FavouriteController::class, 'index'])->name('favourites.index');
    Route::post('/favourites/{listing}', [FavouriteController::class, 'store'])->name('favourites.store');
    Route::delete('/favourites/{listing}', [FavouriteController::class, 'destroy'])->name('favourites.destroy');

    Route::post('/saved-searches', [SavedSearchController::class, 'store'])->name('saved-searches.store');
    Route::delete('/saved-searches/{savedSearch}', [SavedSearchController::class, 'destroy'])->name('saved-searches.destroy');

    Route::post('/listing/{listing}/report', [ListingController::class, 'report'])->middleware('throttle:30,1')->name('listings.report');
});

Route::middleware(['auth', 'can:admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::post('/admin/listings/{listing}/flag', [AdminController::class, 'flag'])->name('admin.listings.flag');
    Route::post('/admin/listings/{listing}/approve', [AdminController::class, 'approve'])->name('admin.listings.approve');
    Route::post('/admin/listings/{listing}/remove', [AdminController::class, 'remove'])->name('admin.listings.remove');
    Route::post('/admin/listings/{listing}/featured', [AdminController::class, 'toggleFeatured'])->name('admin.listings.featured');
    Route::post('/admin/reports/{report}/resolve', [AdminController::class, 'resolveReport'])->name('admin.reports.resolve');
    Route::post('/admin/users/{user}/warn', [AdminController::class, 'warnUser'])->name('admin.users.warn');
    Route::post('/admin/users/{user}/suspend', [AdminController::class, 'suspendUser'])->name('admin.users.suspend');
    Route::post('/admin/users/{user}/unsuspend', [AdminController::class, 'unsuspendUser'])->name('admin.users.unsuspend');
    Route::post('/admin/verification/{verificationRequest}/approve', [AdminController::class, 'approveVerification'])->name('admin.verification.approve');
    Route::post('/admin/verification/{verificationRequest}/reject', [AdminController::class, 'rejectVerification'])->name('admin.verification.reject');
});

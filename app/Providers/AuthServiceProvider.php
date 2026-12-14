<?php

namespace App\Providers;

use App\Models\Chat;
use App\Models\Listing;
use App\Policies\ChatPolicy;
use App\Policies\ListingPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Listing::class => ListingPolicy::class,
        Chat::class => ChatPolicy::class,
    ];

    public function boot(): void
    {
        Gate::define('admin', fn ($user) => (bool) ($user->is_admin ?? false));
    }
}

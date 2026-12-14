<?php

namespace Database\Seeders;

use App\Models\Listing;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $david = User::where('email', 'david@example.com')->first();
        $sarah = User::where('email', 'sarah@example.com')->first();
        $marcus = User::where('email', 'marcus@example.com')->first();
        $bike = Listing::where('title', 'Trek Marlin 5 Mountain Bike - Medium Frame')->first();
        if (! $david || ! $sarah || ! $marcus) {
            return;
        }
        Review::updateOrCreate(
            ['reviewer_id' => $sarah->id, 'seller_id' => $david->id],
            ['listing_id' => $bike?->id, 'rating' => 5, 'body' => 'Bike was exactly as described. Quick pickup in Lincoln Park, great seller.']
        );
        Review::updateOrCreate(
            ['reviewer_id' => $marcus->id, 'seller_id' => $david->id],
            ['listing_id' => null, 'rating' => 5, 'body' => 'Thanks again! Appreciate the desk. Smooth handover.']
        );
    }
}

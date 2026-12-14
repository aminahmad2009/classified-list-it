<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'david@example.com'], [
            'name' => 'David Miller',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'verified_at' => now(),
            'phone' => '(312) 555-0192',
            'phone_visible' => true,
            'location_city' => 'Chicago',
            'location_state' => 'IL',
            'seller_type' => 'private',
            'rating_avg' => 4.9,
            'rating_count' => 24,
            'items_sold' => 32,
            'response_rate' => 100,
        ]);
        // David passes the Phase 2 Verified Seller rules: phone and email
        // verified, member since April 2022 (over 30 days), 32 items sold.
        // created_at and phone_verified_at are set with a query update
        // because they are not mass-assignable on the model.
        User::where('email', 'david@example.com')->update([
            'phone_verified_at' => now(),
            'created_at' => '2022-04-01 09:00:00',
            'updated_at' => now(),
        ]);
        User::updateOrCreate(['email' => 'admin@example.com'], [
            'name' => 'ListIt Admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
            'phone_verified_at' => now(),
            'is_admin' => true,
            'location_city' => 'Chicago',
            'location_state' => 'IL',
        ]);
        User::updateOrCreate(['email' => 'sarah@example.com'], ['name' => 'Sarah Jenkins', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'seller_type' => 'business', 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'marcus@example.com'], ['name' => 'Marcus Vance', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'seller_type' => 'private', 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'elena@example.com'], ['name' => 'Elena Rostova', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'jordan@example.com'], ['name' => 'Jordan Lee', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'amy@example.com'], ['name' => 'Amy Peterson', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'location_city' => 'Chicago', 'location_state' => 'IL']);
    }
}

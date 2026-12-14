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
        User::updateOrCreate(['email' => 'sarah@example.com'], ['name' => 'Sarah Jenkins', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'seller_type' => 'business', 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'marcus@example.com'], ['name' => 'Marcus Vance', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'seller_type' => 'private', 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'elena@example.com'], ['name' => 'Elena Rostova', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'jordan@example.com'], ['name' => 'Jordan Lee', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'location_city' => 'Chicago', 'location_state' => 'IL']);
        User::updateOrCreate(['email' => 'amy@example.com'], ['name' => 'Amy Peterson', 'password' => Hash::make('password'), 'email_verified_at' => now(), 'location_city' => 'Chicago', 'location_state' => 'IL']);
    }
}

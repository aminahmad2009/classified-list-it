<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ListingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'price_cents' => fake()->numberBetween(1000, 500000),
            'is_free' => false,
            'price_type' => 'sale',
            'condition' => 'good',
            'status' => 'live',
            'location_neighbourhood' => 'Lincoln Park',
            'location_city' => 'Chicago',
            'location_state' => 'IL',
            'views' => fake()->numberBetween(0, 200),
        ];
    }
}

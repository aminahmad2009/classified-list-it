<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Cars and Vehicles', 'slug' => 'cars-and-vehicles', 'icon' => 'car', 'sort_order' => 1],
            ['name' => 'Real Estate', 'slug' => 'real-estate', 'icon' => 'home', 'sort_order' => 2],
            ['name' => 'Jobs', 'slug' => 'jobs', 'icon' => 'briefcase', 'sort_order' => 3],
            ['name' => 'Electronics and Mobile', 'slug' => 'electronics-and-mobile', 'icon' => 'phone', 'sort_order' => 4],
            ['name' => 'Home and Furniture', 'slug' => 'home-and-furniture', 'icon' => 'sofa', 'sort_order' => 5],
            ['name' => 'Services', 'slug' => 'services', 'icon' => 'wrench', 'sort_order' => 6],
            ['name' => 'Fashion and Clothing', 'slug' => 'fashion-and-clothing', 'icon' => 'shirt', 'sort_order' => 7],
            ['name' => 'Free Stuff', 'slug' => 'free-stuff', 'icon' => 'gift', 'sort_order' => 8],
        ];
        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
        // Subcategory from the mockups: Bicycles and Cycling under Electronics and Mobile.
        $parent = Category::where('slug', 'electronics-and-mobile')->first();
        if ($parent) {
            Category::updateOrCreate(
                ['slug' => 'bicycles-and-cycling'],
                ['name' => 'Bicycles and Cycling', 'slug' => 'bicycles-and-cycling', 'icon' => 'bike', 'parent_id' => $parent->id, 'sort_order' => 1]
            );
        }
    }
}

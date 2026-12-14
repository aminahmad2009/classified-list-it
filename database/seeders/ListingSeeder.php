<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $david = User::where('email', 'david@example.com')->first();
        if (! $david) {
            return;
        }
        $cat = fn (string $slug) => Category::where('slug', $slug)->firstOrFail();
        $coords = [
            'Lincoln Park' => [41.9259, -87.6465],
            'Wicker Park' => [41.9088, -87.6796],
            'Loop' => [41.8781, -87.6298],
            'Evanston' => [42.0451, -87.6877],
            'Logan Square' => [41.9230, -87.7094],
            'Lakeview' => [41.9408, -87.6538],
            'Gold Coast' => [41.9065, -87.6265],
            'Lincolnwood' => [42.0048, -87.7370],
        ];
        $featured = ['Trek Marlin 5 Mountain Bike - Medium Frame', 'Office Desk and Chair', 'Leather Sofa Couch'];

        $items = [
            [
                'title' => 'Trek Marlin 5 Mountain Bike - Medium Frame',
                'description' => 'Trek Marlin 5 trail-ready mountain bike. 21-speed Shimano drivetrain, hydraulic disc brakes, 29-inch wheels, medium frame size. Ridden very lightly, stored indoors, regularly tuned. Includes kickstand, water bottle cage, and front reflector. Selling because I upgraded to a road bike. Pick up in Lincoln Park, Chicago. Cash or digital payment preferred.',
                'price_cents' => 18000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'like_new',
                'category' => 'bicycles-and-cycling', 'neighbourhood' => 'Lincoln Park', 'views' => 142,
                'specs' => ['Brand' => 'Trek', 'Model' => 'Marlin 5', 'Frame Size' => 'Medium', 'Wheel Size' => '29"', 'Speed' => '21-speed', 'Color' => 'Matte Charcoal'],
            ],
            [
                'title' => 'Office Desk and Chair', 'description' => 'Office desk and chair for quick selling. Good condition, perfect for home office.',
                'price_cents' => null, 'is_free' => true, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'home-and-furniture', 'neighbourhood' => 'Wicker Park', 'views' => 64, 'specs' => [],
            ],
            [
                'title' => 'MacBook Air M1', 'description' => 'MacBook Air M1, 8GB RAM, in good working order.',
                'price_cents' => 45000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'electronics-and-mobile', 'neighbourhood' => 'Loop', 'views' => 88, 'specs' => ['Brand' => 'Apple', 'Model' => 'MacBook Air M1', 'RAM' => '8GB'],
            ],
            [
                'title' => '2012 Honda Civic', 'description' => '2012 Honda Civic, 120k miles, runs well.',
                'price_cents' => 520000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'cars-and-vehicles', 'neighbourhood' => 'Evanston', 'views' => 210, 'specs' => ['Brand' => 'Honda', 'Model' => 'Civic', 'Year' => '2012', 'Mileage' => '120k miles'],
            ],
            [
                'title' => 'Leather Sofa Couch', 'description' => 'Leather sofa couch, free to a good home. Logan Square pickup.',
                'price_cents' => null, 'is_free' => true, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'home-and-furniture', 'neighbourhood' => 'Logan Square', 'views' => 41, 'specs' => [],
            ],
            [
                'title' => 'Acoustic Guitar', 'description' => 'Acoustic guitar, strings are brand new.',
                'price_cents' => 9000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'electronics-and-mobile', 'neighbourhood' => 'Lakeview', 'views' => 33, 'specs' => [],
            ],
            [
                'title' => 'Apartment Studio', 'description' => 'Apartment studio for rent in Gold Coast, Chicago.',
                'price_cents' => 125000, 'is_free' => false, 'price_type' => 'rent_monthly', 'condition' => 'good',
                'category' => 'real-estate', 'neighbourhood' => 'Gold Coast', 'views' => 150, 'specs' => [],
            ],
            [
                'title' => 'Wooden Dining Table', 'description' => 'Wooden dining table, lightly used, seats six.',
                'price_cents' => 5000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'home-and-furniture', 'neighbourhood' => 'Lincolnwood', 'views' => 27, 'specs' => [],
            ],
            [
                'title' => 'Specialized 24 inch Youth Mountain Bike - works great', 'description' => 'Youth mountain bike, works great, free.',
                'price_cents' => null, 'is_free' => true, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'bicycles-and-cycling', 'neighbourhood' => 'Lakeview', 'views' => 19, 'specs' => [],
            ],
            [
                'title' => 'Giant Boulder Mountain Bike 21-speed', 'description' => 'Giant Boulder mountain bike, 21-speed, good condition.',
                'price_cents' => 12000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'good',
                'category' => 'bicycles-and-cycling', 'neighbourhood' => 'Wicker Park', 'views' => 22, 'specs' => ['Brand' => 'Giant', 'Model' => 'Boulder'],
            ],
            [
                'title' => 'Trek 820 Vintage Mountain Bike - Needs tuning', 'description' => 'Vintage Trek 820, needs tuning, fair condition.',
                'price_cents' => 9000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'fair',
                'category' => 'bicycles-and-cycling', 'neighbourhood' => 'Logan Square', 'views' => 15, 'specs' => ['Brand' => 'Trek', 'Model' => '820'],
            ],
            [
                'title' => 'Diamondback Mountain Bike 26 inch', 'description' => 'Diamondback mountain bike, 26 inch, very good condition.',
                'price_cents' => 15000, 'is_free' => false, 'price_type' => 'sale', 'condition' => 'very_good',
                'category' => 'bicycles-and-cycling', 'neighbourhood' => 'Evanston', 'views' => 18, 'specs' => ['Brand' => 'Diamondback'],
            ],
        ];

        foreach ($items as $item) {
            $specs = $item['specs'];
            unset($item['specs']);
            $listing = Listing::updateOrCreate(
                ['title' => $item['title']],
                [
                    'user_id' => $david->id,
                    'category_id' => $cat($item['category'])->id,
                    'description' => $item['description'],
                    'price_cents' => $item['price_cents'],
                    'is_free' => $item['is_free'],
                    'price_type' => $item['price_type'],
                    'condition' => $item['condition'],
                    'status' => 'live',
                    'location_neighbourhood' => $item['neighbourhood'],
                    'location_city' => 'Chicago',
                    'location_state' => 'IL',
                    'latitude' => $coords[$item['neighbourhood']][0] ?? null,
                    'longitude' => $coords[$item['neighbourhood']][1] ?? null,
                    'contact_method' => 'chat_and_phone',
                    'phone' => '(312) 555-0192',
                    'phone_visible' => true,
                    'is_featured' => in_array($item['title'], $featured, true),
                    'views' => $item['views'],
                ]
            );
            foreach ($specs as $key => $value) {
                $listing->specs()->updateOrCreate(['key' => $key], ['value' => $value]);
            }
        }
    }
}

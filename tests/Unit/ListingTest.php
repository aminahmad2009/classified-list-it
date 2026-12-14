<?php

use App\Models\Listing;

test('price label shows FREE for a free listing', function () {
    $listing = new Listing(['is_free' => true, 'price_cents' => null, 'price_type' => 'sale']);
    expect($listing->priceLabel())->toBe('FREE');
});

test('price label shows dollars and per month for rent', function () {
    $listing = new Listing(['is_free' => false, 'price_cents' => 125000, 'price_type' => 'rent_monthly']);
    expect($listing->priceLabel())->toBe('$1,250/mo');
});

test('price label shows dollars for a sale listing', function () {
    $listing = new Listing(['is_free' => false, 'price_cents' => 18000, 'price_type' => 'sale']);
    expect($listing->priceLabel())->toBe('$180');
});

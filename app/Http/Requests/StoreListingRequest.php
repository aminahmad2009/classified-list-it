<?php

namespace App\Http\Requests;

use App\Models\Listing;
use Illuminate\Foundation\Http\FormRequest;

class StoreListingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:100',
            'description' => 'required|string|max:5000',
            'category_id' => 'required_without:category|exists:categories,id',
            'category' => 'nullable|string|max:100',
            'condition' => 'required|in:' . implode(',', Listing::CONDITIONS),
            'price_cents' => 'nullable|integer|min:0|max:100000000',
            'price_dollars' => 'nullable|numeric|min:0|max:1000000',
            'is_free' => 'nullable|boolean',
            'price_type' => 'nullable|in:sale,rent_monthly',
            'location_neighbourhood' => 'required|string|max:255',
            'location_city' => 'nullable|string|max:255',
            'location_state' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'phone_visible' => 'nullable|boolean',
            'contact_method' => 'nullable|in:' . implode(',', Listing::CONTACT_METHODS),
            'photos' => 'nullable|array|max:10',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:10240',
            'cover_index' => 'nullable|integer|min:0|max:9',
            'specs' => 'nullable|array',
            'specs.*.key' => 'nullable|string|max:50',
            'specs.*.value' => 'nullable|string|max:255',
        ];
    }

    protected function prepareForValidation(): void
    {
        $data = [
            'is_free' => $this->boolean('is_free'),
            'phone_visible' => $this->boolean('phone_visible'),
        ];
        // Mobile client field names: neighbourhood, showPhone, category slug.
        if ($this->filled('neighbourhood') && ! $this->filled('location_neighbourhood')) {
            $data['location_neighbourhood'] = $this->input('neighbourhood');
        }
        if ($this->filled('showPhone')) {
            $data['phone_visible'] = $this->boolean('showPhone');
        }
        if ($this->filled('category') && ! $this->filled('category_id')) {
            $slug = (string) $this->input('category');
            $aliases = [
                'electronics' => 'electronics-and-mobile',
                'properties' => 'real-estate',
                'furniture' => 'home-and-furniture',
                'cars' => 'cars-and-vehicles',
            ];
            $slug = $aliases[$slug] ?? $slug;
            $category = \App\Models\Category::where('slug', $slug)->first();
            if ($category) {
                $data['category_id'] = $category->id;
            }
        }
        if ($this->filled('price_dollars') && ! $this->boolean('is_free')) {
            $data['price_cents'] = (int) round((float) $this->input('price_dollars') * 100);
        }
        if ($this->boolean('is_free')) {
            $data['price_cents'] = null;
        }
        $this->merge($data);
    }

    // Only the fields a listing may take from the form.
    public function listingData(): array
    {
        return $this->only([
            'title', 'description', 'category_id', 'condition', 'price_cents',
            'is_free', 'price_type', 'location_neighbourhood', 'location_city',
            'location_state', 'phone', 'phone_visible', 'contact_method',
        ]);
    }
}

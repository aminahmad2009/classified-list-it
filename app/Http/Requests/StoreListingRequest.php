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
            'category_id' => 'required|exists:categories,id',
            'condition' => 'required|in:' . implode(',', Listing::CONDITIONS),
            'price_cents' => 'nullable|integer|min:0|max:100000000',
            'is_free' => 'nullable|boolean',
            'price_type' => 'nullable|in:sale,rent_monthly',
            'location_neighbourhood' => 'required|string|max:255',
            'location_city' => 'nullable|string|max:255',
            'location_state' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'phone_visible' => 'nullable|boolean',
            'photos' => 'nullable|array|max:10',
            'photos.*' => 'image|mimes:jpg,jpeg,png|max:10240',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_free' => $this->boolean('is_free'),
            'phone_visible' => $this->boolean('phone_visible'),
        ]);
    }
}

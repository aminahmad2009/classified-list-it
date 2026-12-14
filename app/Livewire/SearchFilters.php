<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;

class SearchFilters extends Component
{
    public string $q = '';
    public ?string $category = null;
    public ?int $minPrice = null;
    public ?int $maxPrice = null;
    public bool $freeOnly = false;
    public ?string $condition = null;
    public ?string $sellerType = null;
    public ?string $datePosted = null;
    public ?int $distance = null;
    public string $sort = 'recommended';

    public function mount(array $filters = []): void
    {
        $this->q = (string) ($filters['q'] ?? '');
        $this->category = $filters['category'] ?? null;
        $this->minPrice = isset($filters['min_price']) && $filters['min_price'] !== '' ? (int) $filters['min_price'] : null;
        $this->maxPrice = isset($filters['max_price']) && $filters['max_price'] !== '' ? (int) $filters['max_price'] : null;
        $this->freeOnly = ! empty($filters['free_only']);
        $this->condition = $filters['condition'] ?? null;
        $this->sellerType = $filters['seller_type'] ?? null;
        $this->datePosted = $filters['date_posted'] ?? null;
        $this->distance = isset($filters['distance']) && $filters['distance'] !== '' ? (int) $filters['distance'] : null;
        $this->sort = (string) ($filters['sort'] ?? 'recommended');
    }

    public function filters(): array
    {
        return array_filter([
            'q' => $this->q !== '' ? $this->q : null,
            'category' => $this->category,
            'min_price' => $this->minPrice,
            'max_price' => $this->maxPrice,
            'free_only' => $this->freeOnly ? 1 : null,
            'condition' => $this->condition,
            'seller_type' => $this->sellerType,
            'date_posted' => $this->datePosted,
            'distance' => $this->distance,
            'sort' => $this->sort,
        ], fn ($value) => $value !== null && $value !== '');
    }

    public function apply(): void
    {
        $this->redirectRoute('browse.index', $this->filters());
    }

    public function clear(): void
    {
        $this->reset(['q', 'category', 'minPrice', 'maxPrice', 'freeOnly', 'condition', 'sellerType', 'datePosted', 'distance']);
        $this->sort = 'recommended';
        $this->redirectRoute('browse.index');
    }

    public function render()
    {
        return view('livewire.search-filters', [
            'categories' => Category::whereNull('parent_id')->orderBy('sort_order')->get(),
        ]);
    }
}

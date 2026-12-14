<?php

namespace App\Livewire;

use Livewire\Component;

class SearchFilters extends Component
{
    public string $q = '';
    public ?string $category = null;
    public ?int $minPrice = null;
    public ?int $maxPrice = null;
    public bool $freeOnly = false;
    public ?string $condition = null;
    public string $sort = 'recommended';

    public function updated(): void
    {
        $this->dispatch('filters-changed', filters: $this->filters());
    }

    public function filters(): array
    {
        return [
            'q' => $this->q,
            'category' => $this->category,
            'min_price' => $this->minPrice,
            'max_price' => $this->maxPrice,
            'free_only' => $this->freeOnly,
            'condition' => $this->condition,
            'sort' => $this->sort,
        ];
    }

    public function clear(): void
    {
        $this->reset(['q', 'category', 'minPrice', 'maxPrice', 'freeOnly', 'condition']);
        $this->sort = 'recommended';
    }

    public function render()
    {
        return view('livewire.search-filters');
    }
}

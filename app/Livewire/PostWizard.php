<?php

namespace App\Livewire;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;

class PostWizard extends Component
{
    use WithFileUploads;

    public int $step = 1;
    public string $title = '';
    public ?int $categoryId = null;
    public string $condition = 'like_new';
    public string $description = '';
    public ?int $priceCents = null;
    public bool $isFree = false;
    public string $locationNeighbourhood = '';
    public string $phone = '';
    public bool $phoneVisible = true;
    public array $photos = [];

    public function nextStep(): void
    {
        $this->validateStep();
        if ($this->step < 4) {
            $this->step++;
        }
    }

    public function previousStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    protected function validateStep(): void
    {
        if ($this->step === 1) {
            $this->validate(['title' => 'required|string|max:100', 'categoryId' => 'required|exists:categories,id', 'condition' => 'required|in:new,like_new,good,fair']);
        } elseif ($this->step === 2) {
            $this->validate(['description' => 'required|string|max:5000', 'photos' => 'nullable|array|max:10', 'photos.*' => 'image|max:10240']);
        } elseif ($this->step === 3) {
            $this->validate(['locationNeighbourhood' => 'required|string|max:255']);
        }
    }

    public function render()
    {
        return view('livewire.post-wizard', [
            'categories' => Category::whereNull('parent_id')->orderBy('sort_order')->get(),
        ]);
    }
}

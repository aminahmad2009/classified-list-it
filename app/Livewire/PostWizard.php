<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Listing;
use App\Services\PhotoService;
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
    public ?float $priceDollars = null;
    public bool $isFree = false;
    public string $priceType = 'sale';
    public string $locationNeighbourhood = '';
    public string $locationCity = 'Chicago';
    public string $locationState = 'IL';
    public string $phone = '';
    public string $contactMethod = 'chat_and_phone';
    public bool $phoneVisible = true;
    public array $photos = [];
    public int $coverIndex = 0;
    public string $brand = '';
    public string $model = '';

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

    public function goToStep(int $step): void
    {
        if ($step < $this->step) {
            $this->step = $step;
        }
    }

    public function removePhoto(int $index): void
    {
        unset($this->photos[$index]);
        $this->photos = array_values($this->photos);
        if ($this->coverIndex >= count($this->photos)) {
            $this->coverIndex = 0;
        }
    }

    public function setCover(int $index): void
    {
        if (isset($this->photos[$index])) {
            $this->coverIndex = $index;
        }
    }

    protected function validateStep(): void
    {
        if ($this->step === 1) {
            $this->validate([
                'title' => 'required|string|max:100',
                'categoryId' => 'required|exists:categories,id',
                'condition' => 'required|in:new,like_new,very_good,good,fair',
            ]);
        } elseif ($this->step === 2) {
            $this->validate([
                'description' => 'required|string|max:5000',
                'photos' => 'nullable|array|max:10',
                'photos.*' => 'image|max:10240',
            ]);
        } elseif ($this->step === 3) {
            $this->validate([
                'locationNeighbourhood' => 'required|string|max:255',
                'priceDollars' => 'nullable|numeric|min:0|max:1000000',
                'contactMethod' => 'required|in:chat_and_phone,chat_only',
            ]);
        }
    }

    public function save(string $action, PhotoService $photos)
    {
        $this->validateStep();
        $this->validate([
            'title' => 'required|string|max:100',
            'categoryId' => 'required|exists:categories,id',
            'description' => 'required|string|max:5000',
            'locationNeighbourhood' => 'required|string|max:255',
        ]);

        $listing = Listing::create([
            'user_id' => auth()->id(),
            'category_id' => $this->categoryId,
            'title' => $this->title,
            'description' => $this->description,
            'condition' => $this->condition,
            'price_cents' => $this->isFree ? null : ($this->priceDollars === null ? null : (int) round($this->priceDollars * 100)),
            'is_free' => $this->isFree,
            'price_type' => $this->priceType,
            'location_neighbourhood' => $this->locationNeighbourhood,
            'location_city' => $this->locationCity,
            'location_state' => $this->locationState,
            'phone' => $this->phone ?: null,
            'phone_visible' => $this->phoneVisible,
            'contact_method' => $this->contactMethod,
            'status' => Listing::STATUS_DRAFT,
        ]);
        if ($this->brand !== '' || $this->model !== '') {
            if ($this->brand !== '') {
                $listing->specs()->create(['key' => 'Brand', 'value' => $this->brand]);
            }
            if ($this->model !== '') {
                $listing->specs()->create(['key' => 'Model', 'value' => $this->model]);
            }
        }
        $stored = $photos->storeForListing($listing, $this->photos);
        if (isset($stored[$this->coverIndex])) {
            $photos->setCover($listing, $stored[$this->coverIndex]->id);
        }

        if ($action === 'draft') {
            return redirect()->route('profile.index')->with('status', 'Draft saved. Publish it from your profile when you are ready.');
        }
        return redirect()->route('post.review', $listing)->with('status', 'Listing created. Review it before it goes live.');
    }

    public function render()
    {
        return view('livewire.post-wizard', [
            'categories' => Category::whereNull('parent_id')->orderBy('sort_order')->get(),
            'subcategories' => Category::whereNotNull('parent_id')->orderBy('sort_order')->get(),
        ]);
    }
}

<?php

namespace App\Livewire;

use App\Models\Favourite;
use App\Models\Listing;
use Livewire\Component;

class FavouriteButton extends Component
{
    public Listing $listing;
    public bool $isFavourite = false;

    public function mount(): void
    {
        $user = auth()->user();
        $this->isFavourite = $user ? Favourite::where('user_id', $user->id)->where('listing_id', $this->listing->id)->exists() : false;
    }

    public function toggle(): void
    {
        $user = auth()->user();
        if (! $user) {
            $this->redirectRoute('login');
            return;
        }
        if ($this->isFavourite) {
            Favourite::where('user_id', $user->id)->where('listing_id', $this->listing->id)->delete();
            $this->isFavourite = false;
        } else {
            Favourite::firstOrCreate(['user_id' => $user->id, 'listing_id' => $this->listing->id]);
            $this->isFavourite = true;
        }
    }

    public function render()
    {
        return view('livewire.favourite-button');
    }
}

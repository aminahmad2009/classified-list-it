<div>
  <button class="btn {{ $isFavourite ? '' : 'btn-outline' }}" wire:click="toggle" type="button">{{ $isFavourite ? 'Saved to Favorites' : 'Save to Favorites' }}</button>
</div>

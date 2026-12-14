<article class="card listing-card">
  <a href="{{ $listing->url() }}">
    @if ($listing->coverPhoto)
      <img src="{{ $listing->coverPhoto->thumb_url ?? $listing->coverPhoto->url }}" alt="{{ $listing->title }}" loading="lazy">
    @else
      <div class="listing-photo-placeholder">{{ $listing->title }}</div>
    @endif
  </a>
  <div class="card-body">
    <div>
      <span class="price {{ $listing->is_free ? 'price-free' : '' }}">{{ $listing->priceLabel() }}</span>
      <span class="badge">{{ $listing->conditionLabel() }}</span>
      @if ($listing->is_featured)
        <span class="badge badge-free">Featured</span>
      @endif
    </div>
    <div><a href="{{ $listing->url() }}">{{ $listing->title }}</a></div>
    <div class="muted">{{ $listing->location_neighbourhood }}, {{ $listing->location_city }}
      @if ($listing->distanceFrom(41.8781, -87.6298) !== null)
        ({{ $listing->distanceFrom(41.8781, -87.6298) }} mi)
      @endif
      &middot; {{ $listing->conditionLabel() }}
    </div>
    <div class="muted">{{ $listing->created_at->diffForHumans() }} &middot; {{ $listing->views }} views</div>
    @if ($listing->user && $listing->user->isVerified())
      <span class="badge badge-verified">Verified Seller</span>
    @endif
    @auth
      <div style="margin-top:8px;">
        @livewire('favourite-button', ['listing' => $listing], key('fav-' . $listing->id))
      </div>
    @endauth
  </div>
</article>

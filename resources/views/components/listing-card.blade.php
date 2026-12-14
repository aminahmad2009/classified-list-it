<article class="card">
  <a href="{{ $listing->url() }}">
    @if ($listing->coverPhoto)
      <img src="{{ $listing->coverPhoto->url }}" alt="{{ $listing->title }}">
    @else
      <div style="height:180px;background:var(--color-primary-light);display:flex;align-items:center;justify-content:center;">{{ $listing->title }}</div>
    @endif
  </a>
  <div class="card-body">
    <div><span class="price {{ $listing->is_free ? 'price-free' : '' }}">{{ $listing->priceLabel() }}</span></div>
    <div><a href="{{ $listing->url() }}">{{ $listing->title }}</a></div>
    <div class="muted">{{ $listing->location_neighbourhood }}, {{ $listing->location_city }} &middot; {{ ucfirst(str_replace('_', ' ', $listing->condition)) }}</div>
    <div class="muted">{{ $listing->created_at->diffForHumans() }}</div>
    @if ($listing->user && $listing->user->isVerified())
      <span class="badge badge-verified">Verified Seller</span>
    @endif
  </div>
</article>

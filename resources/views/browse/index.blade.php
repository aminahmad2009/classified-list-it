@extends('layouts.app')
@section('content')
<h1>Browse Listings in Chicago, IL</h1>
<p>{{ $total }} Results Found</p>
<div class="layout-browse">
  @include('components.filter-sidebar', ['categories' => $categories, 'filters' => $filters])
  <div>
    <form method="get" style="margin-bottom:16px;">
      <label>Sort by:
        <select class="input" name="sort" onchange="this.form.submit()" style="width:auto;">
          <option value="recommended" {{ ($filters['sort'] ?? 'recommended') === 'recommended' ? 'selected' : '' }}>Recommended</option>
          <option value="newest" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest</option>
          <option value="price_low" {{ ($filters['sort'] ?? '') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
          <option value="price_high" {{ ($filters['sort'] ?? '') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
        </select>
      </label>
    </form>
    <div class="grid">
      @forelse ($listings as $listing)
        @include('components.listing-card', ['listing' => $listing])
      @empty
        <p>No listings found. Try clearing a filter.</p>
      @endforelse
    </div>
    <div style="margin-top:16px;">{{ $listings->links() }}</div>
  </div>
</div>
@endsection

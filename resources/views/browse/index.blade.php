@extends('layouts.app')
@section('content')
<h1>Browse Listings in Chicago, IL</h1>
<p>{{ number_format($total) }} Results Found{{ ! empty($filters['q']) ? ' for "' . $filters['q'] . '"' : '' }}</p>
<div class="layout-browse">
  <div>
    <button class="btn btn-outline filter-toggle" type="button" data-filter-toggle aria-expanded="false" aria-controls="filter-drawer">Filters</button>
    <div class="filter-drawer" id="filter-drawer">
      @include('components.filter-sidebar', ['categories' => $categories, 'filters' => $filters])
    </div>
  </div>
  <div>
    <div class="browse-toolbar">
      <div>
        <a class="btn {{ ($filters['view'] ?? 'grid') === 'grid' ? '' : 'btn-outline' }}" href="{{ route('browse.index', array_merge($filters, ['view' => 'grid'])) }}">Grid View</a>
        <a class="btn {{ ($filters['view'] ?? 'grid') === 'list' ? '' : 'btn-outline' }}" href="{{ route('browse.index', array_merge($filters, ['view' => 'list'])) }}">List View</a>
      </div>
      <form method="get" action="{{ route('browse.index') }}">
        @foreach ($filters as $key => $value)
          @if ($key !== 'sort' && $value !== '' && $value !== null)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
          @endif
        @endforeach
        <label>Sort by:
          <select class="input" name="sort" onchange="this.form.submit()" style="width:auto;">
            <option value="recommended" {{ ($filters['sort'] ?? 'recommended') === 'recommended' ? 'selected' : '' }}>Recommended</option>
            <option value="newest" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest</option>
            <option value="price_low" {{ ($filters['sort'] ?? '') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
            <option value="price_high" {{ ($filters['sort'] ?? '') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
          </select>
        </label>
      </form>
      @auth
        <form method="post" action="{{ route('saved-searches.store') }}" style="display:inline;">
          @csrf
          <input type="hidden" name="query" value="{{ $filters['q'] ?? '' }}">
          @foreach ($filters as $key => $value)
            <input type="hidden" name="filters[{{ $key }}]" value="{{ $value }}">
          @endforeach
          <button class="btn btn-outline" type="submit">Save This Search</button>
        </form>
      @endauth
    </div>
    @if (! empty($savedSearches) && $savedSearches->count())
      <p class="muted">Saved searches:
        @foreach ($savedSearches as $search)
          <a href="{{ route('browse.index', array_merge((array) $search->filters, ['q' => $search->query])) }}">{{ $search->query ?: 'All listings' }}</a>{{ ! $loop->last ? ' | ' : '' }}
        @endforeach
      </p>
    @endif
    <div class="{{ ($filters['view'] ?? 'grid') === 'list' ? 'list-view' : 'grid' }}">
      @forelse ($listings as $listing)
        @include('components.listing-card', ['listing' => $listing, 'view' => $filters['view'] ?? 'grid'])
      @empty
        <div class="empty-state">
          <h2>No listings found</h2>
          <p>Try clearing a filter, or widening the price or distance.</p>
          <p><a class="btn btn-outline" href="{{ route('browse.index') }}">Clear Filters</a></p>
        </div>
      @endforelse
    </div>
    <div style="margin-top:16px;">{{ $listings->links() }}</div>
  </div>
</div>
@endsection

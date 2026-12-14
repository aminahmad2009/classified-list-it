@extends('layouts.app')
@section('content')
<p><a href="{{ route('home') }}">Home</a> &gt; {{ $listing->category->name }} &gt; {{ $listing->title }}</p>
<p><a href="{{ route('browse.index') }}">&larr; Back to Results</a></p>
<div class="layout-detail">
  <div class="card" style="padding:16px;">
    <h1>{{ $listing->title }}</h1>
    <p><span class="price {{ $listing->is_free ? 'price-free' : '' }}">{{ $listing->priceLabel() }}</span> <span class="badge">FREE Posting</span></p>
    <p class="muted">Condition: {{ ucfirst(str_replace('_', ' ', $listing->condition)) }} &middot; Category: {{ $listing->category->name }} &middot; Posted: {{ $listing->created_at->diffForHumans() }} &middot; Views: {{ $listing->views }} &middot; ID: #{{ $listing->id }}</p>
    <h2>Details</h2>
    <p>{{ $listing->description }}</p>
    <h2>Specifications</h2>
    <ul>
      @foreach ($listing->specs as $spec)
        <li>{{ $spec->key }}: {{ $spec->value }}</li>
      @endforeach
    </ul>
    <h2>Location</h2>
    <p>{{ $listing->location_neighbourhood }}, {{ $listing->location_city }}, {{ $listing->location_state }}</p>
    <p class="muted">Approximate neighbourhood shown. Exact address is shared in chat only.</p>
  </div>
  <div>
    @include('components.seller-card', ['listing' => $listing])
    <div style="margin-top:16px;">@include('components.safety-tips')</div>
    <div style="margin-top:16px;">
      <form action="{{ route('favourites.store', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Save to Favorites</button></form>
      <form action="{{ route('listings.report', $listing) }}" method="post" style="display:inline;">@csrf<input type="hidden" name="reason" value="Reported from listing page"><button class="btn btn-outline" type="submit">Report Ad</button></form>
    </div>
  </div>
</div>
@endsection

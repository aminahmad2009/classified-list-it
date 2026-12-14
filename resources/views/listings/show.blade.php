@extends('layouts.app')
@section('content')
<p><a href="{{ route('home') }}">Home</a> &gt; {{ $listing->category->name }} &gt; {{ $listing->title }}</p>
<p><a href="{{ route('browse.index') }}">&larr; Back to Results</a></p>
<div class="layout-detail">
  <div class="card" style="padding:16px;">
    @if ($listing->photos->count())
      <div class="gallery">
        <img src="{{ $listing->photos->first()->url }}" alt="{{ $listing->title }}" class="gallery-main">
      </div>
      <div class="gallery-thumbs">
        @foreach ($listing->photos as $photo)
          <img src="{{ $photo->thumb_url ?? $photo->url }}" alt="Photo {{ $loop->iteration }} of {{ $listing->photos->count() }}" class="{{ $photo->is_cover ? 'thumb-active' : '' }}">
        @endforeach
      </div>
      <p class="muted">1 / {{ $listing->photos->count() }} photos</p>
    @endif
    <h1>{{ $listing->title }}</h1>
    <p><span class="price {{ $listing->is_free ? 'price-free' : '' }}">{{ $listing->priceLabel() }}</span> <span class="badge">FREE Posting</span> <span class="badge">{{ $listing->conditionLabel() }}</span></p>
    <p class="muted">Condition: {{ $listing->conditionLabel() }} &middot; Category: {{ $listing->category->name }} &middot; Posted: {{ $listing->created_at->diffForHumans() }} &middot; Views: {{ $listing->views }} &middot; ID: #{{ $listing->id }}</p>
    <h2>Details</h2>
    <p>{{ $listing->description }}</p>
    @if ($listing->specs->count())
      <h2>Specifications</h2>
      <table class="spec-table">
        @foreach ($listing->specs as $spec)
          <tr><th>{{ $spec->key }}</th><td>{{ $spec->value }}</td></tr>
        @endforeach
      </table>
    @endif
    <h2>Location</h2>
    <div class="location-card">
      <p><strong>{{ $listing->location_neighbourhood }}, {{ $listing->location_city }}, {{ $listing->location_state }}</strong></p>
      <p class="muted">Approximate neighbourhood shown. Exact address is shared in chat only. No live map yet - map provider is still open.</p>
    </div>
  </div>
  <div>
    @include('components.seller-card', ['listing' => $listing])
    <div style="margin-top:16px;">@include('components.safety-tips')</div>
    <div style="margin-top:16px;" class="card">
      <div style="padding:16px;">
        @auth
          @livewire('favourite-button', ['listing' => $listing])
        @else
          <a class="btn btn-outline" href="{{ route('login') }}">Log in to Save to Favorites</a>
        @endauth
        <div style="margin-top:8px;">
          <label for="share-link">Share this listing</label>
          <input class="input" id="share-link" type="text" readonly value="{{ $listing->url() }}" onclick="this.select()">
        </div>
        @auth
          <form action="{{ route('listings.report', $listing) }}" method="post" style="margin-top:8px;">
            @csrf
            <input type="hidden" name="reason" value="Reported from listing page">
            <button class="btn btn-outline" type="submit">Report Ad</button>
          </form>
        @endauth
      </div>
    </div>
  </div>
</div>
<div class="detail-actions" role="group" aria-label="Contact seller">
  @auth
    <form action="{{ route('messages.start', $listing) }}" method="post" style="flex:1;">@csrf<button class="btn" type="submit" style="width:100%;">Chat with Seller</button></form>
  @else
    <a class="btn" href="{{ route('login') }}" style="flex:1;">Chat with Seller</a>
  @endauth
  @if ($listing->displayPhone())
    <a class="btn btn-outline" href="tel:{{ preg_replace('/[^0-9+]/', '', $listing->displayPhone()) }}">Call</a>
  @endif
</div>
@if ($related->count())
  <h2 style="margin-top:24px;">Related Listings</h2>
  <div class="grid">
    @foreach ($related as $relatedListing)
      @include('components.listing-card', ['listing' => $relatedListing])
    @endforeach
  </div>
@endif
@endsection

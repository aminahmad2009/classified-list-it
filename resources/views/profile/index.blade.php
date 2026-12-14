@extends('layouts.app')
@section('content')
<h1>My Profile</h1>
<p>{{ $user->name }} &middot; {{ $user->location_city }}, {{ $user->location_state }}</p>
<p>Rating {{ $user->rating_avg }} ({{ $user->rating_count }} reviews) &middot; {{ $user->items_sold }} items sold &middot; {{ $user->response_rate }}% response rate</p>
<p><strong>Account Stats:</strong> {{ $user->listings_count }} active listings &middot; {{ $favourites->total() }} saved / favourites</p>
<h2>My Listings</h2>
@forelse ($listings as $listing)
  <div class="card" style="padding:12px;margin-bottom:12px;">
    <a href="{{ $listing->url() }}">{{ $listing->title }}</a> - <span class="price">{{ $listing->priceLabel() }}</span> - {{ $listing->status }}
    <a href="{{ route('post.edit', $listing) }}">Edit</a>
  </div>
@empty
  <p>No listings yet. <a href="{{ route('post.create') }}">Post a free listing</a>.</p>
@endforelse
{{ $listings->links() }}
<h2>Saved Items</h2>
@forelse ($favourites as $favourite)
  <div class="card" style="padding:12px;margin-bottom:12px;"><a href="{{ $favourite->listing->url() }}">{{ $favourite->listing->title }}</a></div>
@empty
  <p>No saved items yet.</p>
@endforelse
<h2>Saved Searches</h2>
@forelse ($savedSearches as $search)
  <p>{{ $search->query ?? 'All listings' }}</p>
@empty
  <p>No saved searches yet.</p>
@endforelse
@endsection

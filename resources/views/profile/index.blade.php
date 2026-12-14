@extends('layouts.app')
@section('content')
<h1>My Profile</h1>
<p>{{ $user->name }} &middot; {{ $user->location_city }}, {{ $user->location_state }} &middot; Member since {{ $user->created_at->format('F Y') }}</p>
<p>@if ($user->isVerified())<span class="badge badge-verified">Verified Seller</span>@endif {{ $user->sellerTypeLabel() }}</p>
<p>Rating {{ $user->rating_avg }} ({{ $user->rating_count }} reviews) &middot; {{ $user->items_sold }} items sold &middot; {{ $user->response_rate }}% response rate</p>
<h2>Account Stats</h2>
<div class="stat-grid">
  <div class="card stat-card"><strong>{{ $activeCount }}</strong><br>Active Listings</div>
  <div class="card stat-card"><strong>{{ $favourites->total() }}</strong><br>Saved / Favorites</div>
  <div class="card stat-card"><strong>{{ $draftCount }}</strong><br>Drafts</div>
  <div class="card stat-card"><strong>{{ $soldCount }}</strong><br>Sold</div>
</div>
<div class="tabs">
  <a href="{{ route('profile.index', ['tab' => 'listings']) }}" class="{{ $tab === 'listings' ? 'tab-active' : '' }}">My Listings</a>
  <a href="{{ route('profile.index', ['tab' => 'saved']) }}" class="{{ $tab === 'saved' ? 'tab-active' : '' }}">Saved Items</a>
  <a href="{{ route('profile.index', ['tab' => 'reviews']) }}" class="{{ $tab === 'reviews' ? 'tab-active' : '' }}">Reviews</a>
  <a href="{{ route('profile.index', ['tab' => 'drafts']) }}" class="{{ $tab === 'drafts' ? 'tab-active' : '' }}">Drafts ({{ $draftCount }})</a>
</div>
@if ($tab === 'saved')
  <h2>Saved Items</h2>
  @forelse ($favourites as $favourite)
    <div class="card" style="padding:12px;margin-bottom:12px;"><a href="{{ $favourite->listing->url() }}">{{ $favourite->listing->title }}</a> - <span class="price">{{ $favourite->listing->priceLabel() }}</span></div>
  @empty
    <p>No saved items yet.</p>
  @endforelse
  {{ $favourites->links() }}
@elseif ($tab === 'reviews')
  <h2>Reviews</h2>
  @forelse ($reviews as $review)
    <div class="card" style="padding:12px;margin-bottom:12px;">
      <strong>{{ $review->reviewer->name }}</strong> - {{ $review->rating }} / 5
      <p>{{ $review->body }}</p>
      <p class="muted">{{ $review->created_at->diffForHumans() }}</p>
    </div>
  @empty
    <p>No reviews yet.</p>
  @endforelse
@elseif ($tab === 'drafts')
  <h2>Drafts</h2>
  @forelse ($drafts as $draft)
    <div class="card" style="padding:12px;margin-bottom:12px;">
      <a href="{{ route('post.review', $draft) }}">{{ $draft->title }}</a> - <span class="price">{{ $draft->priceLabel() }}</span> - Draft
      <form action="{{ route('post.publish', $draft) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Publish Draft</button></form>
      <a href="{{ route('post.edit', $draft) }}">Edit</a>
    </div>
  @empty
    <p>No drafts. <a href="{{ route('post.create') }}">Post a free listing</a>.</p>
  @endforelse
@else
  <h2>My Listings</h2>
  @forelse ($listings as $listing)
    <div class="card" style="padding:12px;margin-bottom:12px;">
      <a href="{{ $listing->url() }}">{{ $listing->title }}</a> - <span class="price">{{ $listing->priceLabel() }}</span> - {{ $listing->status }}
      <a href="{{ route('post.edit', $listing) }}">Edit</a>
      @if ($listing->status === 'live')
        <form action="{{ route('post.promote', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Promote</button></form>
        <form action="{{ route('post.mark-sold', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Mark Sold</button></form>
      @endif
      @if ($listing->status === 'draft')
        <form action="{{ route('post.publish', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Publish Draft</button></form>
      @endif
      <form action="{{ route('post.destroy', $listing) }}" method="post" style="display:inline;">@csrf @method('DELETE')<button class="btn btn-outline" type="submit" onclick="return confirm('Delete this listing?')">Delete</button></form>
    </div>
  @empty
    <p>No listings yet. <a href="{{ route('post.create') }}">Post a free listing</a>.</p>
  @endforelse
  {{ $listings->links() }}
@endif
<h2>Saved Searches</h2>
@forelse ($savedSearches as $search)
  <p>
    <a href="{{ route('browse.index', array_merge((array) $search->filters, ['q' => $search->query])) }}">{{ $search->query ?: 'All listings' }}</a>
    <form action="{{ route('saved-searches.destroy', $search) }}" method="post" style="display:inline;">@csrf @method('DELETE')<button class="btn btn-outline" type="submit">Remove</button></form>
  </p>
@empty
  <p>No saved searches yet. Save a search from the browse page.</p>
@endforelse
<h2>Notifications</h2>
<p class="muted">New messages and offers appear in Messages. Email notifications are logged in Phase 1 and sent by mail in production.</p>
<h2>Safety &amp; Verification</h2>
<p>@if ($user->isVerified())<span class="badge badge-verified">Verified</span> Your account is verified.@else Your account is not verified yet. Verification rules are still open - phone and email first, manual review for the Verified badge.@endif</p>
<h2>Help &amp; Support</h2>
<p><a href="{{ route('help') }}">Help</a> &middot; <a href="{{ route('safety') }}">Safety Tips</a> &middot; <a href="{{ route('terms') }}">Terms of Service and Privacy</a></p>
@endsection

@extends('layouts.app')
@section('content')
<h1>{{ $user->name }}</h1>
@if ($user->isVerified())
  <span class="badge badge-verified">Verified Seller</span>
@endif
<p class="muted">Rating {{ $user->rating_avg }} ({{ $user->rating_count }} reviews) &middot; {{ $user->items_sold }} items sold &middot; Member since {{ $user->created_at->format('F Y') }}</p>

<h2>Reviews</h2>
@forelse ($reviews as $review)
  <div class="card" style="padding:16px;margin-bottom:12px;">
    <p><strong>{{ $review->reviewer->name }}</strong> - {{ $review->rating }}/5 &middot; {{ $review->created_at->diffForHumans() }}</p>
    @if ($review->comment)<p>{{ $review->comment }}</p>@endif
    @if ($review->listing)<p class="muted">About: {{ $review->listing->title }}</p>@endif
  </div>
@empty
  <p class="muted">No reviews yet.</p>
@endforelse
{{ $reviews->links() }}

@auth
  @if (auth()->id() !== $user->id)
    <h2>Leave a review</h2>
    <p class="muted">You can leave one review per completed sale. Reviews are only accepted after a listing from this seller is marked sold and you chatted with them.</p>
    <form action="{{ route('users.reviews.store', $user) }}" method="post">
      @csrf
      <label>Listing you bought
        <select class="input" name="listing_id">
          @foreach (auth()->user()->chatsAsBuyer()->where('seller_id', $user->id)->with('listing')->get() as $chat)
            <option value="{{ $chat->listing_id }}">{{ $chat->listing->title }}</option>
          @endforeach
        </select>
      </label>
      <label>Rating (1-5)
        <input class="input" type="number" name="rating" min="1" max="5" required>
      </label>
      <label>Comment
        <textarea class="input" name="body" maxlength="1000"></textarea>
      </label>
      <button class="btn" type="submit">Submit review</button>
    </form>
  @endif
@endauth

<h2>Active listings</h2>
<div class="grid">
  @foreach ($listings as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @endforeach
</div>
{{ $listings->links() }}
@endsection

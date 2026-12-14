<div class="card" style="padding:16px;">
  <h3>{{ $listing->user->name }}</h3>
  @if ($listing->user->isVerified())
    <span class="badge badge-verified">Verified Seller</span>
  @endif
  <p class="muted">Rating {{ $listing->user->rating_avg }} ({{ $listing->user->rating_count }} reviews) &middot; Member since {{ $listing->user->created_at->format('Y') }}</p>
  <p class="muted">{{ $listing->user->items_sold }} items sold &middot; {{ $listing->user->response_rate }}% response rate</p>
  <form action="{{ route('messages.start', $listing) }}" method="post">@csrf<button class="btn" type="submit" style="width:100%;">Chat with {{ explode(' ', $listing->user->name)[0] }}</button></form>
  @if ($listing->user->phone_visible && $listing->user->phone)
    <button class="btn btn-outline" type="button" style="width:100%;margin-top:8px;" onclick="this.textContent='{{ $listing->user->phone }}'">Show Phone Number</button>
  @endif
</div>

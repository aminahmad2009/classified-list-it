<div class="card" style="padding:16px;">
  <h3><a href="{{ route('users.show', $listing->user) }}">{{ $listing->user->name }}</a></h3>
  @if ($listing->user->isVerified())
    <span class="badge badge-verified">Verified Seller</span>
  @endif
  <span class="badge">{{ $listing->user->sellerTypeLabel() }}</span>
  <p class="muted">Rating {{ $listing->user->rating_avg }} ({{ $listing->user->rating_count }} reviews) &middot; Member since {{ $listing->user->created_at->format('Y') }}</p>
  <p class="muted">{{ $listing->user->items_sold }} items sold &middot; {{ $listing->user->response_rate }}% response rate &middot; Usually responds within 1 hour</p>
  <p class="muted">{{ $listing->contact_method === 'chat_only' ? 'Chat only' : 'Chat and phone calls' }}</p>
  @auth
    <form action="{{ route('messages.start', $listing) }}" method="post">@csrf<button class="btn" type="submit" style="width:100%;">Chat with {{ explode(' ', $listing->user->name)[0] }}</button></form>
    <form action="{{ route('listings.offer', $listing) }}" method="post" style="margin-top:8px;">
      @csrf
      <label for="offer_dollars">Make an Offer ($)</label>
      <input class="input" id="offer_dollars" name="offer_dollars" type="number" min="0" step="1" placeholder="e.g. 160">
      <button class="btn btn-outline" type="submit" style="width:100%;margin-top:8px;">Make an Offer</button>
    </form>
  @else
    <a class="btn" href="{{ route('login') }}" style="width:100%;">Log in to Chat with {{ explode(' ', $listing->user->name)[0] }}</a>
  @endauth
  @if ($listing->displayPhone())
    <button class="btn btn-outline" type="button" style="width:100%;margin-top:8px;" onclick="this.textContent='{{ $listing->displayPhone() }}'">Show Phone Number</button>
  @endif
</div>

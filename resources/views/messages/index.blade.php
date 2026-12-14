@extends('layouts.app')
@section('content')
<h1>Messages</h1>
<form method="get" action="{{ route('messages.index') }}" style="display:flex;gap:8px;margin-bottom:12px;">
  <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search messages...">
  <input type="hidden" name="tab" value="{{ request('tab', 'all') }}">
  <button class="btn" type="submit">Search</button>
</form>
<p><a href="{{ route('messages.index', ['tab' => 'all']) }}">All Chats</a> | <a href="{{ route('messages.index', ['tab' => 'buying']) }}">Buying</a> | <a href="{{ route('messages.index', ['tab' => 'selling']) }}">Selling</a></p>
@forelse ($chats as $chat)
  <div class="card" style="padding:16px;margin-bottom:12px;">
    <a href="{{ route('messages.show', $chat) }}"><strong>{{ $chat->otherParty(auth()->user())->name }}</strong> - {{ $chat->listing->title }}</a>
    @if ($chat->unreadCountFor(auth()->user()) > 0)
      <span class="badge">{{ $chat->unreadCountFor(auth()->user()) }} unread</span>
    @endif
    <p class="muted">{{ $chat->latestMessage?->body ?? 'No messages yet.' }} &middot; {{ $chat->last_message_at?->diffForHumans() }}</p>
    <p><span class="price">{{ $chat->listing->priceLabel() }}</span></p>
  </div>
@empty
  <div class="empty-state">
    <h2>No chats yet</h2>
    <p>Open a listing and tap Chat with Seller.</p>
    <p><a class="btn" href="{{ route('browse.index') }}">Browse Listings</a></p>
  </div>
@endforelse
{{ $chats->links() }}
@endsection

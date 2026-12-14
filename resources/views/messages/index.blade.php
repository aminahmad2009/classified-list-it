@extends('layouts.app')
@section('content')
<h1>Messages</h1>
<p><a href="{{ route('messages.index', ['tab' => 'all']) }}">All Chats</a> | <a href="{{ route('messages.index', ['tab' => 'buying']) }}">Buying</a> | <a href="{{ route('messages.index', ['tab' => 'selling']) }}">Selling</a></p>
@forelse ($chats as $chat)
  <div class="card" style="padding:16px;margin-bottom:12px;">
    <a href="{{ route('messages.show', $chat) }}"><strong>{{ $chat->otherParty(auth()->user())->name }}</strong> - {{ $chat->listing->title }}</a>
    <p class="muted">{{ $chat->latestMessage?->body ?? 'No messages yet.' }} &middot; {{ $chat->last_message_at?->diffForHumans() }}</p>
    <p><span class="price">{{ $chat->listing->priceLabel() }}</span></p>
  </div>
@empty
  <p>No chats yet. Open a listing and tap Chat with Seller.</p>
@endforelse
{{ $chats->links() }}
@endsection

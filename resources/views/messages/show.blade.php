@extends('layouts.app')
@section('content')
<h1>{{ $chat->listing->title }}</h1>
<p class="muted">Chat with {{ $chat->otherParty(auth()->user())->name }} &middot; <span class="price">{{ $chat->listing->priceLabel() }}</span></p>
<p><a href="{{ $chat->listing->url() }}">View listing</a></p>
@if ($chat->pendingOffer)
  <p class="badge">Pending offer: ${{ number_format($chat->pendingOffer->amount_cents / 100) }} - {{ $chat->pendingOffer->status }}</p>
@endif
@livewire('chat-box', ['chat' => $chat])
<form action="{{ route('users.block', $chat->otherParty(auth()->user())) }}" method="post" style="margin-top:12px;">
  @csrf
  <button class="btn btn-outline" type="submit" onclick="return confirm('Block this user? You will no longer be able to message each other.')">Block this user</button>
</form>
<form action="{{ route('users.report', $chat->otherParty(auth()->user())) }}" method="post" style="margin-top:8px;display:flex;gap:8px;">
  @csrf
  <input class="input" type="text" name="reason" placeholder="Report this user - reason" required maxlength="500">
  <button class="btn btn-outline" type="submit">Report user</button>
</form>
@endsection

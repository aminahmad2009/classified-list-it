@extends('layouts.app')
@section('content')
<h1>{{ $chat->listing->title }}</h1>
<p class="muted">Chat with {{ $chat->otherParty(auth()->user())->name }}</p>
<div class="card" style="padding:16px;">
  @foreach ($chat->messages as $message)
    <p><strong>{{ $message->sender->name }}:</strong> {{ $message->body }} @if ($message->offer_cents)<span class="badge">Offer ${{ number_format($message->offer_cents / 100) }}</span>@endif <span class="muted">{{ $message->created_at->diffForHumans() }}</span></p>
  @endforeach
  <form action="{{ route('messages.send', $chat) }}" method="post">@csrf
    <input class="input" name="body" required placeholder="Write a message...">
    <button class="btn" type="submit" style="margin-top:8px;">Send</button>
  </form>
</div>
@endsection

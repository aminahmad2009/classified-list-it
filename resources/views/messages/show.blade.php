@extends('layouts.app')
@section('content')
<h1>{{ $chat->listing->title }}</h1>
<p class="muted">Chat with {{ $chat->otherParty(auth()->user())->name }} &middot; <span class="price">{{ $chat->listing->priceLabel() }}</span></p>
<p><a href="{{ $chat->listing->url() }}">View listing</a></p>
@livewire('chat-box', ['chat' => $chat])
@endsection

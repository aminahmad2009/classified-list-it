@extends('layouts.app')
@section('content')
<h1>Review Your Listing</h1>
<p>Check everything before it goes live.</p>
<div class="card" style="padding:16px;">
  @if ($listing->photos->count())
    <div class="gallery-thumbs">
      @foreach ($listing->photos as $photo)
        <img src="{{ $photo->thumb_url ?? $photo->url }}" alt="Photo {{ $loop->iteration }}">
      @endforeach
    </div>
  @endif
  <h2>{{ $listing->title }}</h2>
  <p><span class="price">{{ $listing->priceLabel() }}</span> <span class="badge">{{ $listing->conditionLabel() }}</span> <span class="badge">{{ $listing->category->name }}</span></p>
  <p>{{ $listing->description }}</p>
  @if ($listing->specs->count())
    <ul>@foreach ($listing->specs as $spec)<li>{{ $spec->key }}: {{ $spec->value }}</li>@endforeach</ul>
  @endif
  <p class="muted">{{ $listing->location_neighbourhood }}, {{ $listing->location_city }}, {{ $listing->location_state }} &middot; {{ $listing->contact_method === 'chat_only' ? 'Chat only' : 'Chat and phone' }} &middot; {{ $listing->phone_visible ? 'Phone shown' : 'Phone hidden' }}</p>
  <div style="display:flex;gap:8px;">
    <a class="btn btn-outline" href="{{ route('post.edit', $listing) }}">Edit</a>
    <form action="{{ route('post.publish', $listing) }}" method="post">@csrf<button class="btn" type="submit">Publish Listing</button></form>
  </div>
</div>
@endsection

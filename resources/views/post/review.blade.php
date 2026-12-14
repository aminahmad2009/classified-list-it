@extends('layouts.app')
@section('content')
<h1>Review Your Listing</h1>
<p>Check everything before it goes live.</p>
<div class="card" style="padding:16px;">
  <h2>{{ $listing->title }}</h2>
  <p><span class="price">{{ $listing->priceLabel() }}</span></p>
  <p>{{ $listing->description }}</p>
  <p class="muted">{{ $listing->location_neighbourhood }}, {{ $listing->location_city }}</p>
  <form action="{{ route('post.publish', $listing) }}" method="post">@csrf<button class="btn" type="submit">Publish Listing</button></form>
</div>
@endsection

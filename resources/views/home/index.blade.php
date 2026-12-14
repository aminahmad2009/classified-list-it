@extends('layouts.app')
@section('content')
<h1>Buy, Sell &amp; Find Anything for Free</h1>
<p>The fastest, simplest way to list and discover local classifieds.</p>
<h2>Browse by Categories</h2>
<div class="grid">
  @foreach ($categories as $category)
    <a class="card" style="padding:16px;text-align:center;" href="{{ route('browse.category', $category) }}">{{ $category->name }}<br><span class="muted">{{ $category->listing_count }} listings</span></a>
  @endforeach
</div>
<h2 style="margin-top:24px;">Trending Listings</h2>
<div class="grid">
  @foreach ($trending as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @endforeach
</div>
<h2 style="margin-top:24px;">Featured Free Items</h2>
<div class="grid">
  @foreach ($free as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @endforeach
</div>
<h2 style="margin-top:24px;">Recent Free Listings</h2>
<div class="grid">
  @foreach ($recent as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @endforeach
</div>
<p style="margin-top:24px;"><strong>Why ListIt?</strong> 100% Free - No Commission - Local &amp; Trusted - Quick Messaging</p>
@endsection

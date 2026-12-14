@extends('layouts.app')
@section('content')
<section class="hero">
  <h1>Buy, Sell &amp; Find Anything for Free</h1>
  <p>The fastest, simplest way to list and discover local classifieds.</p>
  <form action="{{ route('browse.index') }}" method="get" class="hero-search">
    <select class="input" name="category" aria-label="Category">
      <option value="">All Categories</option>
      @foreach ($categories as $category)
        <option value="{{ $category->slug }}">{{ $category->name }}</option>
      @endforeach
    </select>
    <input class="input" type="search" name="q" placeholder="Search items, cars, jobs, furniture, apartments...">
    <button class="btn" type="submit">Search</button>
  </form>
  <p class="muted">Chicago, IL &middot; Within 15 miles</p>
</section>
<h2>Browse by Categories</h2>
<div class="grid">
  @foreach ($categories as $category)
    <a class="card category-tile" href="{{ route('browse.category', $category) }}">{{ $category->name }}<br><span class="muted">{{ $category->live_count ?? 0 }} listings</span></a>
  @endforeach
</div>
<h2 style="margin-top:24px;">Trending Listings</h2>
<div class="grid">
  @forelse ($trending as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @empty
    <div class="empty-state"><h2>No trending listings yet</h2><p>New listings will show here once they get views.</p></div>
  @endforelse
</div>
<p><a href="{{ route('browse.index', ['sort' => 'recommended']) }}">See All</a></p>
<h2 style="margin-top:24px;">Featured Free Items</h2>
<div class="grid">
  @forelse ($featured as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @empty
    <div class="empty-state"><h2>No featured items yet</h2><p>Free items will show here once they are posted.</p></div>
  @endforelse
</div>
<h2 style="margin-top:24px;">Recent Free Listings</h2>
<div class="grid">
  @forelse ($free as $listing)
    @include('components.listing-card', ['listing' => $listing])
  @empty
    <div class="empty-state"><h2>No free listings yet</h2><p><a class="btn" href="{{ route('post.create') }}">Post the first free listing</a></p></div>
  @endforelse
</div>
<p><a href="{{ route('browse.index', ['free_only' => 1]) }}">See All</a></p>
<section class="card" style="padding:16px;margin-top:24px;">
  <h2>Why ListIt?</h2>
  <p>100% Free - No Commission - Local &amp; Trusted - Quick Messaging</p>
  <p class="muted">Post 100% free ads in 30 seconds. Chat with sellers, meet in public, inspect before you pay.</p>
  <a class="btn" href="{{ route('post.create') }}">+ Post Free Ad</a>
</section>
@endsection

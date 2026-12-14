@extends('layouts.app')
@section('content')
<h1>Post a Free Listing</h1>
<p>Fill out the details below to publish your ad instantly for free.</p>
<div class="steps"><span>1. Category &amp; Title</span> &rarr; <span>2. Details &amp; Photos</span> &rarr; <span>3. Location &amp; Price</span> &rarr; <span>4. Publish</span></div>
<form action="{{ route('post.store') }}" method="post" enctype="multipart/form-data" class="card" style="padding:16px;">
  @csrf
  <h2>Listing Information</h2>
  <div class="field"><label for="title">Listing Title *</label><input class="input" id="title" name="title" maxlength="100" required value="{{ old('title') }}"></div>
  <div class="field"><label for="category_id">Category *</label><select class="input" id="category_id" name="category_id" required>@foreach ($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach</select></div>
  <div class="field"><label for="condition">Condition *</label><select class="input" id="condition" name="condition"><option value="like_new">Like New / Gently Used</option><option value="new">New</option><option value="good">Good</option><option value="fair">Fair</option></select></div>
  <h2>Upload Photos (Up to 10 photos - Free)</h2>
  <div class="field"><input type="file" name="photos[]" multiple accept="image/jpeg,image/png"></div>
  <p class="muted">Supports JPG, PNG up to 10MB each. High-quality photos get 3x more views.</p>
  <h2>Pricing &amp; Details</h2>
  <div class="field"><label for="price_cents">Price (cents)</label><input class="input" id="price_cents" name="price_cents" type="number" min="0" value="{{ old('price_cents') }}"></div>
  <label><input type="checkbox" name="is_free" value="1"> Mark as FREE / Giveaway</label>
  <div class="field" style="margin-top:16px;"><label for="description">Detailed Description *</label><textarea class="input" id="description" name="description" rows="4" required>{{ old('description') }}</textarea></div>
  <h2>Location &amp; Contact</h2>
  <div class="field"><label for="location_neighbourhood">Location / Neighborhood *</label><input class="input" id="location_neighbourhood" name="location_neighbourhood" required value="{{ old('location_neighbourhood', 'Lincoln Park, Chicago, IL') }}"></div>
  <div class="field"><label for="phone">Phone number</label><input class="input" id="phone" name="phone" value="{{ old('phone') }}"></div>
  <label><input type="checkbox" name="phone_visible" value="1" checked> Show phone number on listing</label>
  <div style="margin-top:16px;">
    <button class="btn btn-outline" type="submit" name="action" value="draft">Save as Draft</button>
    <button class="btn" type="submit" name="action" value="publish">Post My Free Listing Now</button>
  </div>
  <p class="muted">By posting, you agree to ListIt Terms of Service and Safety Guidelines. Listings are always 100% free.</p>
</form>
@endsection

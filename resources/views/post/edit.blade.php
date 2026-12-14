@extends('layouts.app')
@section('content')
<h1>Edit Listing</h1>
<form action="{{ route('post.update', $listing) }}" method="post" enctype="multipart/form-data" class="card" style="padding:16px;">
  @csrf @method('PUT')
  <div class="field"><label>Title</label><input class="input" name="title" maxlength="100" required value="{{ old('title', $listing->title) }}"><span class="muted">{{ strlen($listing->title) }} / 100</span></div>
  <div class="field"><label>Description</label><textarea class="input" name="description" rows="4" required>{{ old('description', $listing->description) }}</textarea></div>
  <div class="field"><label>Category</label><select class="input" name="category_id">
    @foreach ($categories as $category)
      <option value="{{ $category->id }}" {{ $category->id === $listing->category_id ? 'selected' : '' }}>{{ $category->name }}</option>
      @foreach ($subcategories->where('parent_id', $category->id) as $sub)
        <option value="{{ $sub->id }}" {{ $sub->id === $listing->category_id ? 'selected' : '' }}>&nbsp;&nbsp;{{ $sub->name }}</option>
      @endforeach
    @endforeach
  </select></div>
  <div class="field"><label>Condition</label><select class="input" name="condition">
    @foreach (\App\Models\Listing::CONDITIONS as $condition)
      <option value="{{ $condition }}" {{ $listing->condition === $condition ? 'selected' : '' }}>{{ \App\Models\Listing::labelForCondition($condition) }}</option>
    @endforeach
  </select></div>
  <div class="field"><label>Price ($)</label><input class="input" name="price_dollars" type="number" min="0" step="1" value="{{ $listing->is_free ? '' : ($listing->price_cents / 100) }}"></div>
  <label><input type="checkbox" name="is_free" value="1" {{ $listing->is_free ? 'checked' : '' }}> Mark as FREE / Giveaway</label>
  <div class="field" style="margin-top:12px;"><label>Price Type</label><select class="input" name="price_type"><option value="sale" {{ $listing->price_type === 'sale' ? 'selected' : '' }}>For Sale</option><option value="rent_monthly" {{ $listing->price_type === 'rent_monthly' ? 'selected' : '' }}>Rent (per month)</option></select></div>
  <div class="field"><label>Location / Neighborhood</label><input class="input" name="location_neighbourhood" required value="{{ old('location_neighbourhood', $listing->location_neighbourhood) }}"></div>
  <div class="field"><label>Phone</label><input class="input" name="phone" value="{{ old('phone', $listing->phone) }}"></div>
  <div class="field"><label>Contact Method</label><select class="input" name="contact_method"><option value="chat_and_phone" {{ $listing->contact_method === 'chat_and_phone' ? 'selected' : '' }}>Allow both Chat and Phone calls</option><option value="chat_only" {{ $listing->contact_method === 'chat_only' ? 'selected' : '' }}>Chat only</option></select></div>
  <label><input type="checkbox" name="phone_visible" value="1" {{ $listing->phone_visible ? 'checked' : '' }}> Show phone number on listing</label>
  <h2 style="margin-top:16px;">Photos ({{ $listing->photos->count() }} / 10)</h2>
  @foreach ($listing->photos as $photo)
    <div style="display:flex;gap:8px;align-items:center;margin-bottom:8px;">
      <img src="{{ $photo->thumb_url ?? $photo->url }}" alt="Photo" style="width:80px;height:60px;object-fit:cover;">
      <span>{{ $photo->is_cover ? 'Cover' : '' }}</span>
      <form action="{{ route('post.photos.cover', [$listing, $photo->id]) }}" method="post">@csrf<button class="btn btn-outline" type="submit">Set as Cover</button></form>
      <form action="{{ route('post.photos.destroy', [$listing, $photo->id]) }}" method="post">@csrf @method('DELETE')<button class="btn btn-outline" type="submit">Remove</button></form>
    </div>
  @endforeach
  <div class="field"><label>Add More Photos</label><input type="file" name="photos[]" multiple accept="image/jpeg,image/png"></div>
  <button class="btn" type="submit">Save Changes</button>
</form>
@endsection

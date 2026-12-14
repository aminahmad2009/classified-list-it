@extends('layouts.app')
@section('content')
<h1>Edit Listing</h1>
<form action="{{ route('post.update', $listing) }}" method="post" enctype="multipart/form-data" class="card" style="padding:16px;">
  @csrf @method('PUT')
  <div class="field"><label>Title</label><input class="input" name="title" maxlength="100" required value="{{ $listing->title }}"></div>
  <div class="field"><label>Description</label><textarea class="input" name="description" rows="4" required>{{ $listing->description }}</textarea></div>
  <div class="field"><label>Category</label><select class="input" name="category_id">@foreach ($categories as $category)<option value="{{ $category->id }}" {{ $category->id === $listing->category_id ? 'selected' : '' }}>{{ $category->name }}</option>@endforeach</select></div>
  <div class="field"><label>Condition</label><select class="input" name="condition"><option value="like_new" {{ $listing->condition === 'like_new' ? 'selected' : '' }}>Like New</option><option value="new" {{ $listing->condition === 'new' ? 'selected' : '' }}>New</option><option value="good" {{ $listing->condition === 'good' ? 'selected' : '' }}>Good</option><option value="fair" {{ $listing->condition === 'fair' ? 'selected' : '' }}>Fair</option></select></div>
  <div class="field"><label>Location / Neighborhood</label><input class="input" name="location_neighbourhood" required value="{{ $listing->location_neighbourhood }}"></div>
  <button class="btn" type="submit">Save Changes</button>
</form>
@endsection

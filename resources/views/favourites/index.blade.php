@extends('layouts.app')
@section('content')
<h1>Saved Items</h1>
<div class="grid">
  @forelse ($favourites as $favourite)
    @include('components.listing-card', ['listing' => $favourite->listing])
  @empty
    <p>No saved items yet.</p>
  @endforelse
</div>
{{ $favourites->links() }}
@endsection

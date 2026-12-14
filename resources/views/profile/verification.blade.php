@extends('layouts.app')
@section('content')
<h1>Verified Seller</h1>
@if ($user->isVerified())
  <p><span class="badge badge-verified">Verified Seller</span> Your badge is shown on your listings and profile.</p>
@else
  <p class="muted">Complete every step below, or request a manual review from an admin.</p>
@endif
<table class="spec-table">
  @foreach ($checks as $check)
    <tr><th>{{ $check['label'] }}</th><td>{{ $check['passed'] ? 'Done' : 'Missing' }} - {{ $check['detail'] }}</td></tr>
  @endforeach
</table>
@if (! $user->isVerified())
  <form action="{{ route('profile.verification.request') }}" method="post" style="margin-top:16px;">
    @csrf
    <label>Notes for the admin (optional)
      <textarea class="input" name="notes" maxlength="1000"></textarea>
    </label>
    <button class="btn" type="submit">Request manual verification review</button>
  </form>
@endif
@if ($pendingRequest)
  <p class="muted">Your manual review request is pending.</p>
@endif
@endsection

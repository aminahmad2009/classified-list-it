@extends('layouts.app')
@section('content')
<h1>Admin</h1>
<p>Listings: {{ $listingsCount }} &middot; Users: {{ $usersCount }} &middot; Open reports: {{ $reportsOpen }}</p>
<h2>Flagged Listings</h2>
@forelse ($flagged as $listing)
  <p>{{ $listing->title }} - <form action="{{ route('admin.listings.approve', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Approve</button></form></p>
@empty
  <p>No flagged listings.</p>
@endforelse
<h2>Open Reports</h2>
@forelse ($reports as $report)
  <p>{{ $report->reason }} - {{ $report->listing?->title ?? 'No listing' }} - <form action="{{ route('admin.reports.resolve', $report) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Mark Reviewed</button></form></p>
@empty
  <p>No open reports.</p>
@endforelse
@endsection

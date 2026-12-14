@extends('layouts.app')
@section('content')
<h1>Admin</h1>
<p>Listings: {{ $listingsCount }} ({{ $liveCount }} live) &middot; Users: {{ $usersCount }} &middot; Open reports: {{ $reportsOpen }}</p>
<h2>Categories</h2>
<table class="spec-table">
  @foreach ($categories as $category)
    <tr><th>{{ $category->name }}</th><td>{{ $category->listings_count }} listings</td><td>{{ $category->parent_id ? 'Subcategory' : 'Top level' }}</td></tr>
  @endforeach
</table>
<h2>Featured Listings</h2>
@forelse ($featured as $listing)
  <p>{{ $listing->title }} - {{ $listing->priceLabel() }} - <form action="{{ route('admin.listings.featured', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Remove Featured</button></form></p>
@empty
  <p>No featured listings.</p>
@endforelse
<h2>All Listings</h2>
@forelse ($listings as $listing)
  <p>{{ $listing->title }} - {{ $listing->status }} - {{ $listing->user->name }} - {{ $listing->category->name }}
    <form action="{{ route('admin.listings.flag', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Flag</button></form>
    <form action="{{ route('admin.listings.approve', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Approve</button></form>
    <form action="{{ route('admin.listings.featured', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Toggle Featured</button></form>
  </p>
@empty
  <p>No listings.</p>
@endforelse
{{ $listings->links() }}
<h2>Users</h2>
@forelse ($users as $adminUser)
  <p>{{ $adminUser->name }} - {{ $adminUser->email }} - {{ $adminUser->sellerTypeLabel() }} {{ $adminUser->isVerified() ? '- Verified' : '' }} {{ $adminUser->is_admin ? '- Admin' : '' }}</p>
@empty
  <p>No users.</p>
@endforelse
<h2>Flagged Listings</h2>
@forelse ($flagged as $listing)
  <p>{{ $listing->title }} - <form action="{{ route('admin.listings.approve', $listing) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Approve</button></form></p>
@empty
  <p>No flagged listings.</p>
@endforelse
<h2>Open Reports</h2>
@forelse ($reports as $report)
  <p>{{ $report->reason }} - {{ $report->listing?->title ?? 'No listing' }} - by {{ $report->reporter->name }} - <form action="{{ route('admin.reports.resolve', $report) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Mark Reviewed</button></form></p>
@empty
  <p>No open reports.</p>
@endforelse
@endsection

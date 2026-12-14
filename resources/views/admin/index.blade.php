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
  <p>{{ $adminUser->name }} - {{ $adminUser->email }} - {{ $adminUser->sellerTypeLabel() }} {{ $adminUser->isVerified() ? '- Verified' : '' }} {{ $adminUser->is_admin ? '- Admin' : '' }} {{ $adminUser->isSuspended() ? '- Suspended' : '' }}
    <form action="{{ route('admin.users.warn', $adminUser) }}" method="post" style="display:inline;">@csrf<input type="hidden" name="reason" value="Warning from admin."><button class="btn btn-outline" type="submit">Warn</button></form>
    @if ($adminUser->isSuspended())
      <form action="{{ route('admin.users.unsuspend', $adminUser) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Unsuspend</button></form>
    @else
      <form action="{{ route('admin.users.suspend', $adminUser) }}" method="post" style="display:inline;">@csrf<input type="hidden" name="reason" value="Suspended by admin."><button class="btn btn-outline" type="submit">Suspend</button></form>
    @endif
  </p>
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
  <p>{{ $report->reason }} - {{ $report->listing?->title ?? $report->reportedUser?->name ?? 'No listing' }} - by {{ $report->reporter->name }}
    <form action="{{ route('admin.reports.resolve', $report) }}" method="post" style="display:inline;">@csrf
      <select name="outcome">
        <option value="no_action">No action</option>
        <option value="listing_flagged">Flag listing</option>
        <option value="listing_removed">Remove listing</option>
        <option value="user_warned">Warn user</option>
        <option value="user_suspended">Suspend user</option>
      </select>
      <button class="btn" type="submit">Resolve</button>
    </form>
  </p>
@empty
  <p>No open reports.</p>
@endforelse
<h2>Flagged Messages (scam check)</h2>
@forelse ($flaggedMessages as $flaggedMessage)
  <p>{{ $flaggedMessage->body }} - {{ $flaggedMessage->sender->name }} - {{ $flaggedMessage->chat->listing->title }}</p>
@empty
  <p>No flagged messages.</p>
@endforelse
<h2>Verification Requests</h2>
@forelse ($verificationRequests as $verificationRequest)
  <p>{{ $verificationRequest->user->name }} - {{ $verificationRequest->notes ?? 'No notes' }}
    <form action="{{ route('admin.verification.approve', $verificationRequest) }}" method="post" style="display:inline;">@csrf<button class="btn" type="submit">Approve</button></form>
    <form action="{{ route('admin.verification.reject', $verificationRequest) }}" method="post" style="display:inline;">@csrf<button class="btn btn-outline" type="submit">Reject</button></form>
  </p>
@empty
  <p>No pending verification requests.</p>
@endforelse
<h2>Audit Log</h2>
@forelse ($auditLogs as $log)
  <p>{{ $log->created_at->diffForHumans() }} - {{ $log->admin->name }} - {{ $log->action }} - {{ $log->target_type }} #{{ $log->target_id }} - {{ $log->details }}</p>
@empty
  <p>No admin actions logged yet.</p>
@endforelse
@endsection

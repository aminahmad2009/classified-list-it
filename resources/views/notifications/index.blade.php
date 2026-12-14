@extends('layouts.app')
@section('content')
<h1>Notifications @if ($unreadCount > 0)<span class="badge">{{ $unreadCount }} unread</span>@endif</h1>
<form action="{{ route('notifications.read-all') }}" method="post" style="margin-bottom:12px;">
  @csrf
  <button class="btn btn-outline" type="submit">Mark all as read</button>
</form>
@forelse ($notifications as $notification)
  <div class="card" style="padding:16px;margin-bottom:12px;{{ $notification->read_at ? '' : 'border-color:var(--color-primary);' }}">
    <p><strong>{{ $notification->data['title'] ?? 'Notification' }}</strong></p>
    <p>{{ $notification->data['body'] ?? '' }}</p>
    <p class="muted">{{ $notification->created_at->diffForHumans() }} &middot; {{ $notification->data['kind'] ?? '' }}</p>
    @if (! $notification->read_at)
      <form action="{{ route('notifications.read', $notification->id) }}" method="post">
        @csrf
        <button class="btn btn-outline" type="submit">Mark as read</button>
      </form>
    @endif
  </div>
@empty
  <p class="muted">No notifications yet.</p>
@endforelse
{{ $notifications->links() }}
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'ListIt - Free Classifieds' }}</title>
<meta name="description" content="{{ $description ?? 'Buy, sell and find anything for free. Post 100% free ads in 30 seconds. Local classifieds in Chicago, IL.' }}">
<meta property="og:title" content="{{ $title ?? 'ListIt - Free Classifieds' }}">
<meta property="og:description" content="{{ $description ?? 'Buy, sell and find anything for free in Chicago, IL.' }}">
<meta property="og:type" content="website">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@livewireStyles
</head>
<body>
<header class="header">
  <div class="container header-inner">
    <a class="logo" href="{{ route('home') }}">List<span>It</span></a>
    <span class="muted location-pill">Chicago, IL</span>
    <form action="{{ route('browse.index') }}" method="get" class="header-search">
      <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search items, cars, jobs, furniture, apartments...">
      <button class="btn" type="submit">Search</button>
    </form>
    <a href="{{ route('browse.index') }}">Categories</a>
    @auth
      <a href="{{ route('profile.index') }}">{{ auth()->user()->name }}</a>
      <a href="{{ route('messages.index') }}">Messages @if (($unread = app(\App\Services\ChatService::class)->unreadCount(auth()->user())) > 0)<span class="badge">{{ $unread }}</span>@endif</a>
      <a href="{{ route('notifications.index') }}">Notifications @if (($unreadN = auth()->user()->unreadNotifications()->count()) > 0)<span class="badge">{{ $unreadN }}</span>@endif</a>
    @else
      <a href="{{ route('login') }}">Log in</a>
    @endauth
    <a class="btn" href="{{ route('post.create') }}">+ Post Free Ad</a>
  </div>
</header>
<main class="container" style="padding-top:24px;padding-bottom:32px;">
  @if (session('status'))
    <div class="card" style="padding:12px 16px;margin-bottom:16px;">{{ session('status') }}</div>
  @endif
  @if ($errors->any())
    <div class="card" style="padding:12px 16px;margin-bottom:16px;border-color:var(--color-danger);">
      <ul style="margin:0;">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
  @endif
  {{ $slot ?? '' }}
  @yield('content')
</main>
<nav class="bottom-nav">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
  <a href="{{ route('browse.index') }}" class="{{ request()->routeIs('browse.*') ? 'active' : '' }}">Search</a>
  <a href="{{ route('post.create') }}" class="bottom-nav-post">+ Post</a>
  <a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.*') ? 'active' : '' }}">Messages / Chat @auth @if (($unread = app(\App\Services\ChatService::class)->unreadCount(auth()->user())) > 0)<span class="badge">{{ $unread }}</span>@endif @endauth</a>
  <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
</nav>
<footer class="container muted" style="padding-bottom:24px;">
  ListIt - Free Classifieds &middot; <a href="{{ route('about') }}">About</a> &middot; <a href="{{ route('safety') }}">Safety Tips</a> &middot; <a href="{{ route('help') }}">Help</a> &middot; <a href="{{ route('terms') }}">Terms</a>
</footer>
<script src="{{ asset('js/app.js') }}"></script>
@livewireScripts
</body>
</html>

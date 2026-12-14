<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'ListIt - Free Classifieds' }}</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@livewireStyles
</head>
<body>
<header class="header">
  <div class="container header-inner">
    <a class="logo" href="{{ route('home') }}">List<span>It</span></a>
    <span class="muted">Chicago, IL</span>
    <form action="{{ route('browse.index') }}" method="get" style="flex:1;display:flex;gap:8px;">
      <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search items, cars, jobs, furniture, apartments...">
      <button class="btn" type="submit">Search</button>
    </form>
    <a href="{{ route('browse.index') }}">Categories</a>
    @auth
      <a href="{{ route('profile.index') }}">{{ auth()->user()->name }}</a>
      <a href="{{ route('messages.index') }}">Messages</a>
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
  {{ $slot ?? '' }}
  @yield('content')
</main>
<nav class="bottom-nav">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
  <a href="{{ route('browse.index') }}" class="{{ request()->routeIs('browse.*') ? 'active' : '' }}">Search</a>
  <a href="{{ route('post.create') }}">Post</a>
  <a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.*') ? 'active' : '' }}">Messages / Chat</a>
  <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
</nav>
<footer class="container muted" style="padding-bottom:24px;">
  ListIt - Free Classifieds &middot; <a href="#">About</a> &middot; <a href="#">Safety Tips</a> &middot; <a href="#">Help</a> &middot; <a href="#">Terms</a> &middot; <a href="#">Download App</a>
</footer>
<script src="{{ asset('js/app.js') }}"></script>
@livewireScripts
</body>
</html>

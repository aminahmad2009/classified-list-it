<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'ListIt - Free Classifieds' }}</title>
<meta name="description" content="{{ $description ?? 'Buy, sell and find anything for free. Post 100% free ads in 30 seconds. Local classifieds in Chicago, IL.' }}">
<link rel="canonical" href="{{ $canonical ?? url()->current() }}">
<meta property="og:title" content="{{ $title ?? 'ListIt - Free Classifieds' }}">
<meta property="og:description" content="{{ $description ?? 'Buy, sell and find anything for free in Chicago, IL.' }}">
<meta property="og:type" content="{{ $ogType ?? 'website' }}">
<meta property="og:url" content="{{ $canonical ?? url()->current() }}">
@if (! empty($ogImage))
<meta property="og:image" content="{{ $ogImage }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:image" content="{{ $ogImage }}">
@else
<meta name="twitter:card" content="summary">
@endif
<meta name="twitter:title" content="{{ $title ?? 'ListIt - Free Classifieds' }}">
<meta name="twitter:description" content="{{ $description ?? 'Buy, sell and find anything for free in Chicago, IL.' }}">
@if (! empty($jsonLd))
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
@if (! empty($breadcrumbs))
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => collect($breadcrumbs)->map(fn ($crumb, $i) => ['@type' => 'ListItem', 'position' => $i + 1, 'name' => $crumb['label'], 'item' => $crumb['url']])->all()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endif
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@livewireStyles
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>
<header class="header">
  <div class="container header-inner">
    <a class="logo" href="{{ route('home') }}">List<span>It</span></a>
    <span class="muted location-pill">Chicago, IL</span>
    <form action="{{ route('browse.index') }}" method="get" class="header-search" role="search">
      <label class="sr-only" for="header-search" style="position:absolute;left:-999px;">Search listings</label>
      <input class="input" id="header-search" type="search" name="q" value="{{ request('q') }}" placeholder="Search items, cars, jobs, furniture, apartments..." aria-label="Search listings">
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
<main id="main-content" class="container" style="padding-top:24px;padding-bottom:32px;">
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
<nav class="bottom-nav" aria-label="Main navigation">
  <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
  <a href="{{ route('browse.index') }}" class="{{ request()->routeIs('browse.*') ? 'active' : '' }}">Search</a>
  <a href="{{ route('post.create') }}" class="bottom-nav-post">+ Post</a>
  <a href="{{ route('messages.index') }}" class="{{ request()->routeIs('messages.*') ? 'active' : '' }}">Messages / Chat @auth @if (($unread = app(\App\Services\ChatService::class)->unreadCount(auth()->user())) > 0)<span class="badge">{{ $unread }}</span>@endif @endauth</a>
  <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
</nav>
<footer class="container muted" style="padding-bottom:24px;">
  ListIt - Free Classifieds &middot; <a href="{{ route('about') }}">About</a> &middot; <a href="{{ route('safety') }}">Safety Tips</a> &middot; <a href="{{ route('help') }}">Help</a> &middot; <a href="{{ route('terms') }}">Terms</a> &middot; <a href="{{ route('privacy') }}">Privacy</a>
</footer>
<script src="{{ asset('js/app.js') }}"></script>
@livewireScripts
</body>
</html>

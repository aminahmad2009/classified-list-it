<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'ListIt' }}</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<main class="container" style="max-width:480px;padding-top:48px;">
  @yield('content')
</main>
</body>
</html>

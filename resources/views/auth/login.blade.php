@extends('layouts.guest')
@section('content')
<h1>Log in to ListIt</h1>
<form method="post" action="/login">@csrf
  <div class="field"><label>Email</label><input class="input" type="email" name="email" required></div>
  <div class="field"><label>Password</label><input class="input" type="password" name="password" required></div>
  <button class="btn" type="submit" style="width:100%;">Log in</button>
</form>
<p>No account yet? <a href="{{ route('register') }}">Create one</a>.</p>
@endsection

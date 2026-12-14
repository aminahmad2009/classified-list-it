@extends('layouts.guest')
@section('content')
<h1>Create your ListIt account</h1>
<form method="post" action="/register">@csrf
  <div class="field"><label>Name</label><input class="input" name="name" required></div>
  <div class="field"><label>Email</label><input class="input" type="email" name="email" required></div>
  <div class="field"><label>Password</label><input class="input" type="password" name="password" required></div>
  <button class="btn" type="submit" style="width:100%;">Create account</button>
</form>
@endsection

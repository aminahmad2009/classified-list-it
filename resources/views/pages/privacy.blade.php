@extends('layouts.app')
@section('content')
<h1>Privacy Policy</h1>
<p>ListIt is a free classifieds platform. This page explains what data ListIt collects and how it is used.</p>
<h2>What ListIt collects</h2>
<p>Your name, email address, and phone number if you choose to share it. Your listings, photos, messages, favourites, and saved searches. ListIt shows an approximate neighbourhood on the map, never your exact home address.</p>
<h2>How it is used</h2>
<p>To show your listings, let buyers contact you, send you notifications about messages and offers, and keep the platform safe. ListIt does not sell your data.</p>
<h2>Your choices</h2>
<p>You can hide your phone number on a listing, block a user, report a listing, and delete a listing at any time. Contact us through Help and Support to ask for a copy or deletion of your account data.</p>
<h2>Push notifications</h2>
<p>If you use the mobile app and allow notifications, ListIt stores an Expo push token on the server so it can tell you about new messages and offers. You can turn notifications off in your device settings, and ListIt deletes tokens that Expo reports as no longer registered.</p>
<p>Questions: use <a href="{{ route('help') }}">Help and Support</a>.</p>
@endsection

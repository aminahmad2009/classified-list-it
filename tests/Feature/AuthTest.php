<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('a guest is redirected from profile and post pages', function () {
    $this->get('/profile')->assertRedirect('/login');
    $this->get('/post')->assertRedirect('/login');
    $this->get('/messages')->assertRedirect('/login');
});

test('an authenticated user can see their profile', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->get('/profile')->assertOk()->assertSee($user->name);
});

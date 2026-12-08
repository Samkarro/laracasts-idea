<?php

use Illuminate\Support\Facades\Auth;

use function Pest\Laravel\assertAuthenticated;

it('registers a user', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('@register-button')
        ->assertPathIs('/');
    assertAuthenticated();
    expect(Auth::user())->toMatchArray([
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);
});

it('requires a valid email', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'johnie')
        ->fill('password', 'password')
        ->click('@register-button')
        ->assertPathIs('/register');
});

it('requires a compliant password', function () {
    visit('/register')
        ->fill('name', 'John Doe')
        ->fill('email', 'john@gmail.com')
        ->fill('password', 'pass')
        ->click('@register-button')
        ->assertPathIs('/register');
});

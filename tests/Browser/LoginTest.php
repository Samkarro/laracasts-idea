<?php

use App\Models\User;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertAuthenticated;
use function Pest\Laravel\assertGuest;

it('logs a user in', function () {

    // Arrange
    $user = User::factory()->create([
        'password' => 'password123',
    ]);

    // Act
    visit('/login')
        ->fill('email', $user->email)
        ->fill('password', 'password123')
        ->click('@login-button')
        // Assert
        ->assertPathIs('/');

    // Also assert but fuc u
    assertAuthenticated();
});

it('logs a user out', function () {
    /** @var User $user */
    $user = User::factory()->create();

    actingAs($user);

    visit('/')
        ->click('@logout-button');

    assertGuest();
});

<?php

use App\Models\Idea;
use App\Models\User;

use function Pest\Laravel\actingAs;

it('creates a new idea', function () {
    /** @var User $user */
    $user = User::factory()->create();

    actingAs($user);

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Example Title')
        ->click('@button-status-in_progress')
        ->fill('description', "Description example")
        ->click('Create')
        ->assertPathIs('/ideas');

    expect(Idea::count())->toBe(1);
    expect($user->ideas()->first())->toMatchArray([
        'title' => 'Example Title',
        'status' => 'in_progress',
        'description' => 'Description example'
    ]);
});

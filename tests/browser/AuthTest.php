<?php

use App\Models\User;

it('registers a user', function () {
    visit('/register')
        ->type('name', 'John Doe')
        ->type('email', 'john@example.com')
        ->type('password', 'Password123')
        ->press('@register-button')
        ->assertPathIs('/ideas');

    expect(User::count())->toBe(1);
    $this->assertAuthenticated();
});

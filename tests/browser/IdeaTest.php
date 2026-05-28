<?php

use App\Models\User;

it('shows all the ideas', function() {
    $this->actingAs($user = User::factory()->create());

    $user->ideas()->create([
        'description' => 'build a thing'
    ]);

    visit('/ideas')
        ->assertSee('build a thing');
});
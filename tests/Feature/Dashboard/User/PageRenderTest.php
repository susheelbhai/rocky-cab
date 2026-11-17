<?php

use App\Models\Auth\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('user dashboard page renders successfully', function () {
    $this->actingAs($this->user)
        ->get(route('dashboard'))
        ->assertOk();
});

test('user profile page renders successfully', function () {
    $this->actingAs($this->user)
        ->get(route('profile.show'))
        ->assertOk();
});

test('user profile edit page renders successfully', function () {
    $this->actingAs($this->user)
        ->get(route('profile.edit'))
        ->assertOk();
});

test('user appearance settings page renders successfully', function () {
    skipUnlessNamedRoute('appearance.edit');

    $this->actingAs($this->user)
        ->get(route('appearance.edit'))
        ->assertOk();
});

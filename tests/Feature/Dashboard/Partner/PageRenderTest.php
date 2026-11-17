<?php

use App\Models\Auth\Partner;

beforeEach(function () {
    $this->partner = Partner::unguarded(fn () => Partner::create([
        'name' => 'Test Partner',
        'email' => 'partner@example.com',
        'password' => bcrypt('password'),
    ]));
});

test('partner dashboard page renders successfully', function () {
    $this->actingAs($this->partner, 'partner')
        ->get(route('partner.dashboard'))
        ->assertOk();
});

test('partner profile edit page renders successfully', function () {
    $this->actingAs($this->partner, 'partner')
        ->get(route('partner.profile.edit'))
        ->assertOk();
});

test('partner appearance settings page renders successfully', function () {
    $this->actingAs($this->partner, 'partner')
        ->get(route('partner.appearance.edit'))
        ->assertOk();
});

test('partner password edit page renders successfully', function () {
    $this->actingAs($this->partner, 'partner')
        ->get(route('partner.password.edit'))
        ->assertOk();
});

<?php

use App\Models\Auth\User;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->token = $this->user->createToken('user-token', ['role:user'])->plainTextToken;
});

test('user notification show api returns screen and params', function () {
    $notification = $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'Thank you for contacting us',
            'screen' => 'dashboard',
            'params' => [],
        ],
        'read_at' => null,
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/user/notification/'.$notification->id)
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.screen', 'dashboard')
        ->assertJsonPath('data.params', [])
        ->assertJsonMissingPath('data.url');
});

test('user unread notifications api returns screen and params', function () {
    $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'Unread contact form',
            'screen' => 'dashboard',
            'params' => [],
        ],
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/user/notifications/unread')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.data.data.0.data.screen', 'dashboard')
        ->assertJsonPath('data.data.data.0.data.params', [])
        ->assertJsonMissingPath('data.data.data.0.data.url');
});

test('user unread count api returns count', function () {
    $this->user->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => ['title' => 'Unread'],
        'read_at' => null,
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/user/notifications/unread-count')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.count', 1);
});

<?php

use App\Models\Auth\Admin;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->admin = Admin::unguarded(function () {
        return Admin::create([
            'name' => 'Admin User',
            'email' => 'admin.notifications.api@example.com',
            'phone' => '9000001002',
            'password' => 'password',
        ]);
    });
    $this->token = $this->admin->createToken('admin-token', ['role:admin'])->plainTextToken;
});

test('admin notification show api derives screen and params from stored legacy url', function () {
    $notification = $this->admin->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'New Contact Form Submission',
            'url' => 'https://old.example.test/admin/userQuery/3',
            'data' => ['id' => 3],
        ],
        'read_at' => null,
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/admin/notification/'.$notification->id)
        ->assertOk()
        ->assertJsonPath('data.screen', 'admin.userQuery.show')
        ->assertJsonPath('data.params.userQuery', '3')
        ->assertJsonMissingPath('data.url');
});

test('admin notification show api returns screen and params for legacy url payload', function () {
    $notification = $this->admin->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'New Contact Form Submission',
            'url' => route('admin.userQuery.show', 3),
            'data' => ['id' => 3],
        ],
        'read_at' => null,
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/admin/notification/'.$notification->id)
        ->assertOk()
        ->assertJsonPath('data.screen', 'admin.userQuery.show')
        ->assertJsonPath('data.params.userQuery', '3')
        ->assertJsonMissingPath('data.url');
});

test('admin notification show api returns screen and params', function () {
    $notification = $this->admin->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'New Contact Form Submission',
            'screen' => 'admin.dashboard',
            'params' => [],
        ],
        'read_at' => null,
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/admin/notification/'.$notification->id)
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.screen', 'admin.dashboard')
        ->assertJsonPath('data.params', [])
        ->assertJsonMissingPath('data.url');
});

test('admin unread notifications api returns screen and params', function () {
    $this->admin->notifications()->create([
        'id' => (string) Str::uuid(),
        'type' => 'test',
        'data' => [
            'type' => 'contact_form',
            'title' => 'Unread contact form',
            'screen' => 'admin.dashboard',
            'params' => [],
        ],
    ]);

    $this->withHeaders([
        'Authorization' => 'Bearer '.$this->token,
        'Accept' => 'application/json',
    ])->getJson('/api/v1/admin/notifications/unread')
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.data.data.0.data.screen', 'admin.dashboard')
        ->assertJsonPath('data.data.data.0.data.params', [])
        ->assertJsonMissingPath('data.data.data.0.data.url');
});

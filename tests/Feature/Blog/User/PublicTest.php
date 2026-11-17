<?php

use App\Models\Auth\User;
use App\Models\Blog\Blog;

beforeEach(function () {
    $this->blog = Blog::unguarded(function () {
        return Blog::create([
            'title' => 'Test Blog',
            'slug' => 'test-blog',
            'is_active' => true,
        ]);
    });
});

test('public pages are reachable', function (string $method, string $route, ?string $parameterKey) {
    $parameters = [];

    if ($parameterKey === 'blog') {
        $parameters = [$this->blog->slug];
    }

    $url = route($route, $parameters, false);

    $response = $this->call($method, $url);

    $response->assertOk();
})->with('blogPublicGetRoutes');

test('public forms can be submitted', function () {
    $user = User::factory()->create();

    $url = route('blog.comment', $this->blog->id, false);

    $response = $this->actingAs($user)->post($url, [
        'name' => 'Test User',
        'email' => 'test.user@example.com',
        'phone' => '1234567890',
        'comment' => 'Nice post',
    ]);

    $response->assertStatus(302);
    $response->assertSessionHasNoErrors();
});

dataset('blogPublicGetRoutes', [
    ['GET', 'blog.index', null],
    ['GET', 'blog.show', 'blog'],
]);

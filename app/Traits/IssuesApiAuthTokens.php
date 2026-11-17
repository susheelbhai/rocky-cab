<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

trait IssuesApiAuthTokens
{
    protected function isApiRequest(): bool
    {
        return request()->attributes->get('render_type') === 'json';
    }

    protected function respondWithToken(object $user, string $role, string $message = 'Login successful', int $status = 200): JsonResponse
    {
        $token = $user->createToken("{$role}-token", ["role:{$role}"])->plainTextToken;

        return $this->respond('', $message, [
            'token' => $token,
            'user' => $user,
        ], $status);
    }

    protected function revokeApiToken(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return $this->respond('', 'Logged out successfully');
    }
}

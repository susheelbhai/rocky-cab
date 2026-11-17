<?php

namespace App\Http\Controllers\Auth\User;

use App\Http\Controllers\Controller;
use App\Models\Auth\User;
use App\Traits\IssuesApiAuthTokens;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    use IssuesApiAuthTokens;

    public function create()
    {
        return $this->render('auth/user/register');
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['required', 'string', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        if ($this->isApiRequest()) {
            return $this->respondWithToken($user, 'user', 'Registration successful', 201);
        }

        // Preserve guest session id so MigrateGuestCartOnLogin can attach the cart
        // after Auth::login() regenerates the session (same pattern as login).
        $request->session()->put('_pre_login_session_id', $request->session()->getId());

        Auth::login($user);

        return $this->respond('dashboard', '');
    }
}

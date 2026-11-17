# Social Login (OAuth) Guide

This app supports "Continue with …" social login via [Laravel Socialite](https://laravel.com/docs/socialite). This guide covers how the flow works here and how to set up a provider end to end.

## How it works in this project

Social login is **login-only** and **matched by email**:

1. The user clicks a "Continue with X" button, which sends them to `/{prefix}/auth/{provider}`.
2. That route redirects to the provider (Google, Facebook, …) for consent.
3. The provider redirects back to `/{prefix}/auth/{provider}/callback`.
4. The callback looks up an existing account **by the email returned from the provider**.
   - If a matching account exists → the user is logged in.
   - If no account exists → behavior depends on the [auto-registration toggle](#auto-registration):
     - **Off (default):** the user is sent back to login with an error. No new account is created.
     - **On (user role only):** a new account is created from the provider profile and the user is logged in.

Each role (admin, user, partner, and any other auth role) has its own `SocialAuthController` and its own set of enabled providers.

### The three moving parts

| Part | Where | Purpose |
|------|-------|---------|
| Provider registry | `config/services.php` → `supportedSocialProviders.{role}` | Which providers are enabled for each role, and which Socialite `driver` each maps to |
| Credentials | `config/services.php` → per-provider block (`google`, `facebook`, …) | Client ID / secret / redirect, read from `.env` |
| Routes | `routes/auth/{role}.php` | `social.login` (redirect) and `social.callback` (handle) |
| Button | `resources/js/components/auth/ContinueWithSocial.tsx` | The "Continue with …" button on login pages |

### Routes

Every role's auth routes define:

```php
Route::get('auth/{provider}', [SocialAuthController::class, 'redirectToProvider'])
    ->name('social.login');

Route::get('auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback'])
    ->name('social.callback');
```

Route names are prefixed per role. For example, the admin routes resolve to `admin.social.login` / `admin.social.callback` at paths `/admin/auth/{provider}` and `/admin/auth/{provider}/callback`. The user routes are unprefixed: `social.login` / `social.callback` at `/auth/{provider}`.

> **Note — the redirect URI is set at runtime.** The controller constructor overwrites each driver's `redirect` config with `route('social.callback', $provider)`:
>
> ```php
> foreach ($this->supportedProviders as $provider => $data) {
>     Config::set("services.{$data['driver']}.redirect", route('social.callback', $provider));
> }
> ```
>
> So the `redirect` value in each provider block of `config/services.php` is a fallback default — the effective callback URL is derived from the current role's route. The redirect URI you register with the provider must match this generated URL exactly (scheme, host, path). See [Finding the exact callback URL](#finding-the-exact-callback-url).

## Supported providers

Declared in `config/services.php` under `supportedSocialProviders.all`:

| Provider key | Socialite driver | Type |
|--------------|------------------|------|
| `google` | `google` | built-in |
| `facebook` | `facebook` | built-in |
| `x` | `x` | built-in |
| `linkedin` | `linkedin-openid` | built-in |
| `github` | `github` | built-in |
| `gitlab` | `gitlab` | built-in |
| `bitbucket` | `bitbucket` | built-in |
| `slack` | `slack` | built-in |
| `apple` | `apple` | community (`socialiteproviders/apple`) |
| `amazon` | `amazon` | community (`socialiteproviders/amazon`) |

The `all` list is the master reference. What is actually **enabled per role** is defined in the role-specific lists (`admin`, `user`, `partner`, …). A provider only works for a role if it appears in that role's list.

```php
'supportedSocialProviders' => [
    'all' => [ /* master reference of every supported provider */ ],
    'admin' => [
        'google' => ['driver' => 'google'],
        'facebook' => ['driver' => 'facebook'],
    ],
    'user' => [
        'google' => ['driver' => 'google'],
    ],
    'partner' => [
        'google' => ['driver' => 'google'],
    ],
],
```

## Auto-registration

By default, social login is login-only: a provider account whose email has no matching record is rejected. You can opt into **auto-creating a user account** on first social login via a config toggle. This is supported for the **`user` role only** — admin, partner, and distributor never auto-register (creating a privileged account from any external email is a security risk).

Toggle in `config/services.php`:

```php
'socialAutoRegister' => [
    'user' => env('SOCIAL_AUTO_REGISTER_USER', false),
],
```

Enable it via `.env`:

```dotenv
SOCIAL_AUTO_REGISTER_USER=true
```

When enabled and a user logs in with a provider whose email is not yet registered, the callback creates a `User` from the provider profile:

| Field | Source |
|-------|--------|
| `name` | provider name → nickname → `"User"` fallback |
| `email` | provider email |
| `{provider}_id` | provider account id (e.g. `google_id`) |
| `avatar` | provider avatar URL |
| `password` | a random hashed value (the account has no usable password; the user signs in via the provider or password reset) |
| `email_verified_at` | set to now (the provider already verified the email) |

A `Registered` event is fired, then the user is logged in and sent to the dashboard. Run `php artisan config:clear` after changing the toggle.

## Setup: worked example (Google)

### 1. Create OAuth credentials with the provider

1. Go to the [Google Cloud Console](https://console.cloud.google.com/) → **APIs & Services → Credentials**.
2. Create an **OAuth client ID** of type **Web application**.
3. Under **Authorized redirect URIs**, add the callback URL for each role that will use Google (see [Finding the exact callback URL](#finding-the-exact-callback-url)). For example:
   - `https://your-app.test/auth/google/callback` (user)
   - `https://your-app.test/admin/auth/google/callback` (admin)
4. Copy the **Client ID** and **Client secret**.

### 2. Add credentials to `.env`

```dotenv
GOOGLE_CLIENT_ID=your-client-id
GOOGLE_CLIENT_SECRET=your-client-secret
# Optional — a fallback only; the effective redirect is derived from the route
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"
```

The matching `config/services.php` block already reads these:

```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
],
```

### 3. Enable the provider for the role(s)

Make sure the provider appears in each role's list in `supportedSocialProviders`. Google is already enabled for `admin`, `user`, and `partner` above. To enable it for another role, add it to that role's array with the correct driver.

### 4. Add the button to the login page

Use the shared component with the provider key:

```tsx
import ContinueWithSocial from '@/components/auth/ContinueWithSocial';

<ContinueWithSocial platform="google" />
```

The button calls `route('social.login', 'google')` for the current role. You can pass an explicit `href` to override the target if needed.

### 5. Test

Clear config cache and visit the login page, then click the button:

```bash
php artisan config:clear
```

Sign in with an account whose email already exists in that role's table. You should be logged in and redirected to the dashboard. Using an email with no matching account returns you to login with "No user account associated with this google account."

## Environment variable reference

Add only the providers you actually use.

```dotenv
# Google
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=

# Facebook
FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT_URI=

# X (Twitter)
X_CLIENT_ID=
X_CLIENT_SECRET=
X_REDIRECT_URI=

# LinkedIn (driver: linkedin-openid)
LINKEDIN_CLIENT_ID=
LINKEDIN_CLIENT_SECRET=
LINKEDIN_REDIRECT_URI=

# GitHub
GITHUB_CLIENT_ID=
GITHUB_CLIENT_SECRET=
GITHUB_REDIRECT_URI=

# GitLab
GITLAB_CLIENT_ID=
GITLAB_CLIENT_SECRET=
GITLAB_REDIRECT_URI=

# Bitbucket
BITBUCKET_CLIENT_ID=
BITBUCKET_CLIENT_SECRET=
BITBUCKET_REDIRECT_URI=

# Slack
SLACK_CLIENT_ID=
SLACK_CLIENT_SECRET=
SLACK_REDIRECT_URI=

# Apple (community provider — extra keys required)
APPLE_CLIENT_ID=
APPLE_CLIENT_SECRET=
APPLE_REDIRECT_URI=
APPLE_TEAM_ID=
APPLE_KEY_ID=
APPLE_PRIVATE_KEY=

# Amazon (community provider)
AMAZON_CLIENT_ID=
AMAZON_CLIENT_SECRET=
AMAZON_REDIRECT_URI=
```

## Community providers (Apple, Amazon)

Apple and Amazon are not built into Socialite. They are installed as `socialiteproviders/apple` and `socialiteproviders/amazon` and registered through an event listener at `app/Listeners/Auth/SocialiteProvidersListener.php`:

```php
public function handle(SocialiteWasCalled $event): void
{
    $event->extendSocialite('apple', \SocialiteProviders\Apple\Provider::class);
    $event->extendSocialite('amazon', \SocialiteProviders\Amazon\Provider::class);
}
```

To add another community provider (from [socialiteproviders.com](https://socialiteproviders.com)):

1. `composer require socialiteproviders/{name}`
2. Register it in `SocialiteProvidersListener::handle()` with `$event->extendSocialite('{driver}', Provider::class)`.
3. Add a credentials block in `config/services.php` (the config key must match the driver name exactly).
4. Add the provider to the relevant role list(s) in `supportedSocialProviders`.
5. Add the `.env` keys.

> Because these packages live in the basekit installer, if you add a new Composer dependency register it in the installer helper so fresh installs pick it up (see the package-first workflow), then run `composer require` in this project.

## Finding the exact callback URL

The redirect URI you register with each provider must exactly match what the app generates. Since the controller derives it from `route('social.callback', $provider)`, the surest way to get the real value is:

```bash
php artisan route:list --name=social
```

Look at the `social.callback` path for the role you're configuring, prepend your `APP_URL`, and register that. Examples:

| Role | Callback URL pattern |
|------|----------------------|
| user | `{APP_URL}/auth/{provider}/callback` |
| admin | `{APP_URL}/admin/auth/{provider}/callback` |
| partner | `{APP_URL}/partner/auth/{provider}/callback` |

## Troubleshooting

- **"redirect_uri_mismatch"** — the URI registered with the provider does not match the app's generated callback URL. Confirm with `php artisan route:list --name=social` and register the exact path (including the role prefix and `https`).
- **"No account is registered with this {Provider} email. Please sign up first."** — expected when the provider email has no matching account and [auto-registration](#auto-registration) is off. Either the account must already exist with the same email, or enable `SOCIAL_AUTO_REGISTER_USER=true` (user role only).
- **"Unable to login with {Provider}."** — a Socialite exception (bad credentials, revoked consent, network). Verify the client ID/secret in `.env` and that config cache is cleared (`php artisan config:clear`).
- **Button does nothing / 404** — the provider is not listed in that role's `supportedSocialProviders` array, or the provider key passed to `ContinueWithSocial` doesn't match a configured key.
- **Config not picked up** — run `php artisan config:clear` (and `config:cache` in production after changes).

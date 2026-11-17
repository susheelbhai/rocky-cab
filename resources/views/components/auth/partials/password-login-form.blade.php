@props([
    'submitUrl' => '',
    'canResetPassword' => true,
    'forgotPasswordRoute' => 'password.request',
    'identifierLabel' => 'Email or Phone',
    'identifierPlaceholder' => 'email@example.com or phone number',
    'identifierInputType' => 'text',
    'inputClass' => '',
    'buttonLabel' => 'Log in',
])

@php
    $inputClass = $inputClass ?: 'flex h-9 w-full min-w-0 rounded-input border border-input bg-input-bg px-3 py-1 text-base text-input-text shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground focus-visible:border-secondary focus-visible:ring-[3px] focus-visible:ring-secondary/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';
    $action = $submitUrl ?: (Route::has('login') ? route('login') : '');
@endphp

<form method="POST" action="{{ $action }}" id="password-login-form" class="space-y-6">
    @csrf

    <div class="grid gap-6">
        {{-- Email/Phone field --}}
        <div class="grid gap-2">
            <label for="login" class="text-sm font-medium leading-none select-none">
                {{ $identifierLabel }}
            </label>
            <input
                id="login"
                type="{{ $identifierInputType }}"
                name="login"
                x-model="login"
                class="{{ $inputClass }}"
                placeholder="{{ $identifierPlaceholder }}"
                value="{{ old('login') }}"
                required
                autofocus
                autocomplete="username"
                tabindex="1"
            >
            @error('login')
                <p class="text-sm text-destructive">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password field --}}
        <div class="grid gap-2">
            <div class="flex items-center">
                <label for="password" class="text-sm font-medium leading-none select-none">
                    Password
                </label>
                @if ($canResetPassword)
                    <a
                        href="{{ route($forgotPasswordRoute) }}"
                        class="ml-auto cursor-pointer text-sm text-primary decoration-primary/50 underline-offset-4 transition-colors duration-300 hover:underline"
                        tabindex="5"
                    >
                        Forgot password?
                    </a>
                @endif
            </div>
            <div class="relative" x-data="{ showPassword: false }">
                <input
                    id="password"
                    :type="showPassword ? 'text' : 'password'"
                    name="password"
                    class="{{ $inputClass }} pr-10"
                    placeholder="Password"
                    required
                    autocomplete="current-password"
                    tabindex="2"
                >
                <button
                    type="button"
                    x-on:click="showPassword = !showPassword"
                    class="absolute right-0 top-0 flex h-full cursor-pointer items-center px-3 py-2 text-muted-foreground hover:text-foreground focus:outline-none"
                    aria-label="Toggle password visibility"
                    tabindex="-1"
                >
                    <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4" aria-hidden="true">
                        <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                        <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                        <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                        <line x1="2" x2="22" y1="2" y2="22"/>
                    </svg>
                </button>
            </div>
            @error('password')
                <p class="text-sm text-destructive">{{ $message }}</p>
            @enderror
        </div>

        {{-- Remember me --}}
        <div class="flex items-center space-x-3">
            <input
                id="remember"
                type="checkbox"
                name="remember"
                value="1"
                {{ old('remember') ? 'checked' : '' }}
                class="peer size-4 shrink-0 cursor-pointer rounded-[4px] border border-input accent-primary shadow-xs outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                tabindex="3"
            >
            <label for="remember" class="cursor-pointer text-sm font-medium leading-none select-none">
                Remember me
            </label>
        </div>
    </div>

    {{-- Submit button --}}
    <button
        type="submit"
        class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-primary-foreground transition-colors disabled:cursor-not-allowed disabled:opacity-60"
        tabindex="4"
    >
        {{ $buttonLabel }}
    </button>
</form>

<script>
    (function () {
        var form = document.getElementById('password-login-form');
        if (!form) return;
        form.addEventListener('submit', function () {
            var btn = form.querySelector('button[type="submit"]');
            if (!btn) return;
            btn.disabled = true;
            btn.innerHTML = '<svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> {{ $buttonLabel }}';
        });
    })();
</script>

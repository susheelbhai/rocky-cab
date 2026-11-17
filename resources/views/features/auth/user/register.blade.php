<x-layout.user.guest
    title="Create an account"
    description="Enter your details below to create your account"
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Register - {{ config('app.name') }}</title>
    </x-slot>

    @php
        $inputClass =
            'flex h-9 w-full min-w-0 rounded-input border border-input bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground focus-visible:border-secondary focus-visible:ring-[3px] focus-visible:ring-secondary/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';
    @endphp

    <x-form.type.login
        title="Create an account"
        description="Enter your details below to create your account"
        action="{{ route('register') }}"
        submitName="Register"
        :showHeading="false"
        form-class="space-y-6"
    >
        <div class="grid gap-6">
            <div class="grid gap-2">
                <label for="name" class="text-sm leading-none font-medium select-none">Name</label>
                <input
                    id="name"
                    class="{{ $inputClass }}"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Full name"
                    required
                    autofocus
                    autocomplete="name"
                    tabindex="1"
                >
                @error('name')
                    <x-form.validation-error :value="$message" class="mt-2" />
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="email" class="text-sm leading-none font-medium select-none">Email address</label>
                <input
                    id="email"
                    class="{{ $inputClass }}"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="email@example.com"
                    required
                    autocomplete="email"
                    tabindex="2"
                >
                @error('email')
                    <x-form.validation-error :value="$message" />
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="phone" class="text-sm leading-none font-medium select-none">Phone number</label>
                <input
                    id="phone"
                    class="{{ $inputClass }}"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="Phone number"
                    required
                    autocomplete="tel"
                    tabindex="3"
                >
                @error('phone')
                    <x-form.validation-error :value="$message" />
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="password" class="text-sm leading-none font-medium select-none">Password</label>
                <div class="relative" x-data="{ showPassword: false }">
                    <input
                        id="password"
                        :type="showPassword ? 'text' : 'password'"
                        name="password"
                        class="{{ $inputClass }} pr-10"
                        placeholder="Password"
                        required
                        autocomplete="new-password"
                        tabindex="4"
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
                    <x-form.validation-error :value="$message" />
                @enderror
            </div>

            <div class="grid gap-2">
                <label for="password_confirmation" class="text-sm leading-none font-medium select-none">Confirm password</label>
                <div class="relative" x-data="{ showPassword: false }">
                    <input
                        id="password_confirmation"
                        :type="showPassword ? 'text' : 'password'"
                        name="password_confirmation"
                        class="{{ $inputClass }} pr-10"
                        placeholder="Confirm password"
                        required
                        autocomplete="new-password"
                        tabindex="5"
                    >
                    <button
                        type="button"
                        x-on:click="showPassword = !showPassword"
                        class="absolute right-0 top-0 flex h-full cursor-pointer items-center px-3 py-2 text-muted-foreground hover:text-foreground focus:outline-none"
                        aria-label="Toggle confirm password visibility"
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
                @error('password_confirmation')
                    <x-form.validation-error :value="$message" />
                @enderror
            </div>
        </div>

        <div class="text-center text-sm text-muted-foreground">
            Already have an account?
            <a
                href="{{ route('login') }}"
                class="cursor-pointer decoration-neutral-300 underline-offset-4 transition-colors duration-300 ease-out hover:decoration-current dark:decoration-neutral-500"
                tabindex="6"
            >Log in</a>
        </div>

        <script>
            (function () {
                var form = document.getElementById('auth-primary-form');
                if (!form) return;
                form.addEventListener('submit', function () {
                    var btn = form.querySelector('button[type="submit"]');
                    if (!btn) return;
                    btn.disabled = true;
                    btn.innerHTML = '<svg class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Register';
                });
            })();
        </script>
    </x-form.type.login>
</x-layout.user.guest>

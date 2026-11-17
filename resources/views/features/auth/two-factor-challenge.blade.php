<x-layout.user.guest
    title="Two-factor authentication"
    description="Enter the 6-digit code from your authenticator app"
>
    <x-slot name="head">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Two-factor challenge - {{ config('app.name') }}</title>
    </x-slot>

    <div x-data="{ useRecoveryCode: false }" class="space-y-4">
        <form method="POST" action="{{ $submitUrl }}" class="space-y-4">
            @csrf

            <div x-show="!useRecoveryCode">
                <div class="grid gap-2">
                    <label for="code" class="text-sm font-medium">Authentication Code</label>
                    <input
                        id="code"
                        name="code"
                        type="text"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-center text-input-text tracking-widest outline-none"
                        placeholder="000000"
                        maxlength="6"
                        autofocus
                        x-bind:disabled="useRecoveryCode"
                    />
                    @error('code')
                        <span class="text-sm text-destructive">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div x-show="useRecoveryCode" x-cloak>
                <div class="grid gap-2">
                    <label for="recovery_code" class="text-sm font-medium">Recovery Code</label>
                    <input
                        id="recovery_code"
                        name="recovery_code"
                        type="text"
                        autocomplete="one-time-code"
                        class="h-10 w-full rounded-div border border-input bg-input-bg px-3 text-input-text outline-none"
                        placeholder="Recovery code"
                        x-bind:disabled="!useRecoveryCode"
                    />
                    @error('recovery_code')
                        <span class="text-sm text-destructive">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <button
                type="submit"
                class="inline-flex h-9 w-full cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-xs outline-none transition-[color,box-shadow] hover:bg-primary/90 focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 disabled:cursor-not-allowed disabled:opacity-50"
            >
                Continue
            </button>
        </form>

        <button
            type="button"
            class="w-full cursor-pointer text-sm text-muted-foreground underline"
            x-on:click="useRecoveryCode = !useRecoveryCode"
            x-text="useRecoveryCode ? 'Use an authenticator code' : 'Use a recovery code'"
        >Use a recovery code</button>

        <div class="text-center">
            <a href="{{ $loginUrl }}" class="cursor-pointer text-sm text-primary underline">Back to login</a>
        </div>
    </div>
</x-layout.user.guest>

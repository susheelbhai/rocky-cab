@props([
    'otpEnabled' => true,
])

@if ($otpEnabled)
    <div class="mb-6 grid grid-cols-2 gap-2 rounded-div border border-border p-1">
        <button
            type="button"
            x-on:click="switchToPassword()"
            :class="method === 'password'
                ? 'bg-primary text-primary-foreground'
                : 'text-muted-foreground hover:text-foreground'"
            class="cursor-pointer rounded-button px-3 py-2 text-sm font-medium transition-colors"
        >
            Password
        </button>
        <button
            type="button"
            x-on:click="switchToOtp()"
            :class="method === 'otp'
                ? 'bg-primary text-primary-foreground'
                : 'text-muted-foreground hover:text-foreground'"
            class="cursor-pointer rounded-button px-3 py-2 text-sm font-medium transition-colors"
        >
            Login with OTP
        </button>
    </div>
@endif

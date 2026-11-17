@props([
    'otpSendUrl' => '',
    'otpVerifyUrl' => '',
    'identifierLabel' => 'Email address',
    'identifierPlaceholder' => 'email@example.com',
    'identifierInputType' => 'email',
    'inputClass' => '',
    'otpIdentifier' => '',
    'otpStep' => 'send',
])

@php
    $inputClass = $inputClass ?: 'flex h-9 w-full min-w-0 rounded-input border border-input bg-input-bg px-3 py-1 text-base text-input-text shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground focus-visible:border-secondary focus-visible:ring-[3px] focus-visible:ring-secondary/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';
@endphp

<div
    x-data="{
        step: @js($otpStep),
        identifier: @js($otpIdentifier),
        code: '',
        processing: false,
        resendSeconds: 0,
        resendTimer: null,

        init() {
            if (this.identifier === '' && this.$el._x_dataStack?.[1]?.email) {
                this.identifier = this.$el._x_dataStack[1].email;
            }
            this.$watch('identifier', (value) => {
                const parent = this.$el._x_dataStack?.[1];
                if (parent) {
                    parent.email = value;
                }
            });
            if (this.step === 'verify') {
                this.startResendTimer();
            }
        },

        startResendTimer() {
            this.resendSeconds = 60;
            if (this.resendTimer) {
                clearInterval(this.resendTimer);
            }
            this.resendTimer = setInterval(() => {
                this.resendSeconds--;
                if (this.resendSeconds <= 0) {
                    clearInterval(this.resendTimer);
                    this.resendTimer = null;
                }
            }, 1000);
        },

        handleOtpInput(event, index) {
            const value = event.target.value.replace(/\D/g, '').slice(0, 1);
            event.target.value = value;
            if (value.length === 1 && index < 5) {
                const next = event.target.nextElementSibling;
                if (next) next.focus();
            }
            this.updateCode();
        },

        handleOtpKeydown(event, index) {
            if (event.key === 'Backspace' && !event.target.value && index > 0) {
                const prev = event.target.previousElementSibling;
                if (prev) prev.focus();
            }
        },

        handleOtpPaste(event) {
            event.preventDefault();
            const paste = (event.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
            const inputs = this.$refs.otpContainer.querySelectorAll('input');
            paste.split('').forEach((char, i) => {
                if (inputs[i]) inputs[i].value = char;
            });
            this.updateCode();
            const lastFilled = Math.min(paste.length, 6) - 1;
            if (inputs[lastFilled]) inputs[lastFilled].focus();
        },

        updateCode() {
            const inputs = this.$refs.otpContainer.querySelectorAll('input');
            this.code = Array.from(inputs).map(input => input.value).join('');
        }
    }"
    class="space-y-6"
>
    {{-- Step 1: Send OTP --}}
    <div x-show="step === 'send'">
        <form method="POST" action="{{ $otpSendUrl }}" class="grid gap-6" x-on:submit="processing = true">
            @csrf

            <div class="grid gap-2">
                <label for="otp-identifier" class="text-sm font-medium leading-none select-none">
                    {{ $identifierLabel }}
                </label>
                <input
                    id="otp-identifier"
                    type="{{ $identifierInputType }}"
                    name="identifier"
                    x-model="identifier"
                    class="{{ $inputClass }}"
                    placeholder="{{ $identifierPlaceholder }}"
                    required
                    autofocus
                >
                @error('identifier')
                    <span class="text-sm text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <button
                type="submit"
                :disabled="processing || !identifier"
                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-primary-foreground transition-colors disabled:cursor-not-allowed disabled:opacity-60"
            >
                <svg x-show="processing" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Send login code
            </button>
        </form>
    </div>

    {{-- Step 2: Verify OTP --}}
    <div x-show="step === 'verify'" x-cloak>
        <form method="POST" action="{{ $otpVerifyUrl }}" class="grid gap-6" x-on:submit="processing = true">
            @csrf
            <input type="hidden" name="identifier" :value="identifier">
            <input type="hidden" name="code" :value="code">

            <p class="text-center text-sm text-muted-foreground">
                Enter the login code sent to
                <span class="font-medium text-foreground" x-text="identifier"></span>
            </p>

            <div class="grid gap-2">
                <label class="text-center text-sm font-medium leading-none select-none">
                    Login code
                </label>
                <div class="flex justify-center gap-2" x-ref="otpContainer" x-on:paste="handleOtpPaste($event)">
                    <template x-for="i in 6" :key="i">
                        <input
                            type="text"
                            maxlength="1"
                            inputmode="numeric"
                            pattern="[0-9]"
                            x-on:input="handleOtpInput($event, i - 1)"
                            x-on:keydown="handleOtpKeydown($event, i - 1)"
                            class="h-10 w-10 rounded-div border border-input bg-input-bg text-center text-lg font-medium text-input-text shadow-xs outline-none focus-visible:border-secondary focus-visible:ring-[3px] focus-visible:ring-secondary/50"
                        >
                    </template>
                </div>
                @error('code')
                    <span class="text-center text-sm text-destructive">{{ $message }}</span>
                @enderror
            </div>

            <div class="flex items-center space-x-3">
                <input
                    id="otp-remember"
                    type="checkbox"
                    name="remember"
                    value="1"
                    class="peer size-4 shrink-0 cursor-pointer rounded-[4px] border border-input accent-primary shadow-xs outline-none focus-visible:ring-[3px] focus-visible:ring-ring/50"
                >
                <label for="otp-remember" class="cursor-pointer text-sm font-medium leading-none select-none">
                    Remember me
                </label>
            </div>

            <button
                type="submit"
                :disabled="processing || code.length < 6"
                class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-primary-foreground transition-colors disabled:cursor-not-allowed disabled:opacity-60"
            >
                <svg x-show="processing" class="h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Verify and log in
            </button>
        </form>

        <div class="mt-6 flex items-center justify-between text-sm">
            <button
                type="button"
                x-on:click="step = 'send'; code = ''"
                class="cursor-pointer text-primary hover:underline"
            >
                Change email or phone
            </button>

            <form method="POST" action="{{ $otpSendUrl }}">
                @csrf
                <input type="hidden" name="identifier" :value="identifier">
                <button
                    type="submit"
                    :disabled="resendSeconds > 0"
                    class="cursor-pointer text-primary hover:underline disabled:cursor-not-allowed disabled:text-muted-foreground disabled:no-underline"
                >
                    <span x-show="resendSeconds > 0" x-text="'Resend in ' + resendSeconds + 's'"></span>
                    <span x-show="resendSeconds <= 0">Resend code</span>
                </button>
            </form>
        </div>
    </div>
</div>

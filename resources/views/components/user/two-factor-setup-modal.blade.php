@props([
    'qrCodeSvg' => '',
    'secretKey' => '',
])

<div x-data="{ open: false, step: 1, code: '' }">
    {{-- Trigger button --}}
    <button
        @click="open = true; step = 1; code = ''"
        type="button"
        class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
    >
        Enable Two-Factor Authentication
    </button>

    {{-- Modal --}}
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-50 flex items-center justify-center"
    >
        {{-- Backdrop --}}
        <div class="fixed inset-0 bg-black/50" @click="open = false"></div>

        {{-- Dialog Card --}}
        <div
            class="relative z-10 w-full max-w-md rounded-div border border-border bg-card p-6 shadow-lg"
            @keydown.escape.window="open = false"
        >
            {{-- Close button --}}
            <button
                @click="open = false"
                type="button"
                class="absolute right-4 top-4 cursor-pointer text-muted-foreground hover:text-foreground"
                aria-label="Close"
            >
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>

            {{-- Step 1: QR Code + Secret Key --}}
            <div x-show="step === 1">
                <div class="mb-4 text-center">
                    <h3 class="text-lg font-semibold text-foreground">Enable Two-Factor Authentication</h3>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Scan the QR code or enter the setup key in your authenticator app.
                    </p>
                </div>

                {{-- QR Code --}}
                <div class="mx-auto flex max-w-xs justify-center">
                    <div class="aspect-square w-48 rounded-div border border-border p-4">
                        <div class="flex h-full w-full items-center justify-center">
                            {!! $qrCodeSvg !!}
                        </div>
                    </div>
                </div>

                {{-- Separator --}}
                <div class="relative my-4 flex items-center justify-center">
                    <div class="absolute inset-0 top-1/2 h-px w-full bg-border"></div>
                    <span class="relative bg-card px-2 text-xs text-muted-foreground">or, enter the code manually</span>
                </div>

                {{-- Secret Key --}}
                <div class="flex items-stretch overflow-hidden rounded-div border border-border" x-data="{ keyCopied: false }">
                    <input
                        type="text"
                        readonly
                        value="{{ $secretKey }}"
                        class="w-full bg-background px-3 py-2 text-sm text-foreground outline-none"
                    />
                    <button
                        @click="
                            navigator.clipboard.writeText('{{ $secretKey }}').then(() => {
                                keyCopied = true;
                                setTimeout(() => keyCopied = false, 2000);
                            });
                        "
                        type="button"
                        class="cursor-pointer border-l border-border px-3 hover:bg-muted"
                        aria-label="Copy secret key"
                    >
                        <svg x-show="!keyCopied" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-muted-foreground" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                            <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
                        </svg>
                        <svg x-show="keyCopied" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-success" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </button>
                </div>

                {{-- Continue button --}}
                <div class="mt-4">
                    <button
                        @click="step = 2"
                        type="button"
                        class="w-full cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        Continue
                    </button>
                </div>
            </div>

            {{-- Step 2: Verification Code --}}
            <div x-show="step === 2" x-cloak>
                <div class="mb-4 text-center">
                    <h3 class="text-lg font-semibold text-foreground">Verify Authentication Code</h3>
                    <p class="mt-1 text-sm text-muted-foreground">
                        Enter the 6-digit code from your authenticator app.
                    </p>
                </div>

                <form method="POST" action="{{ route('two-factor.confirm') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="two-factor-code" class="sr-only">Verification Code</label>
                        <input
                            id="two-factor-code"
                            type="text"
                            name="code"
                            x-model="code"
                            maxlength="6"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            autocomplete="one-time-code"
                            placeholder="000000"
                            class="w-full rounded-button border border-border bg-input-bg px-3 py-2 text-center text-lg tracking-widest text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary"
                        />
                        @error('code')
                            <p class="mt-1 text-sm text-destructive">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-3">
                        <button
                            @click="step = 1"
                            type="button"
                            class="flex-1 cursor-pointer rounded-button bg-secondary px-4 py-2 text-sm font-medium text-secondary-foreground hover:bg-secondary/80"
                        >
                            Back
                        </button>
                        <button
                            type="submit"
                            :disabled="code.length < 6"
                            class="flex-1 cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            Verify & Enable
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

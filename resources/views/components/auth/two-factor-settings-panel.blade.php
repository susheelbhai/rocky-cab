@props([
    'twoFactorEnabled' => false,
    'requiresConfirmation' => true,
    'pendingSetup' => false,
    'qrCodeSvg' => null,
    'manualSetupKey' => null,
    'recoveryCodes' => [],
    'urls' => [],
])

@php
    $inputClass = 'flex h-9 w-full min-w-0 rounded-input border border-input bg-input-bg px-3 py-1 text-center text-lg tracking-widest text-input-text shadow-xs transition-[color,box-shadow] outline-none placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground focus-visible:border-secondary focus-visible:ring-[3px] focus-visible:ring-secondary/50 disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm';
    $primaryButtonClass = 'inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground shadow-xs outline-none transition-colors hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60';
    $secondaryButtonClass = 'inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-button bg-secondary px-4 py-2 text-sm font-medium text-secondary-foreground shadow-xs outline-none transition-colors hover:bg-secondary/80 disabled:cursor-not-allowed disabled:opacity-60';
    $destructiveButtonClass = 'inline-flex h-9 cursor-pointer items-center justify-center gap-2 whitespace-nowrap rounded-button bg-destructive px-4 py-2 text-sm font-medium text-destructive-foreground shadow-xs outline-none transition-colors hover:bg-destructive/90 disabled:cursor-not-allowed disabled:opacity-60';
@endphp

<div class="rounded-div border border-border bg-card p-6 text-card-foreground shadow-sm">
    <div class="mb-6 space-y-1">
        <h3 class="text-lg font-medium text-foreground">Two-factor authentication</h3>
        <p class="text-sm text-muted-foreground">
            Add an extra layer of security to your account using an authenticator app.
        </p>
    </div>

    @if ($twoFactorEnabled)
        <div class="mb-6 rounded-div border border-success bg-success/10 p-4">
            <span class="block text-sm font-medium text-success">Two-factor authentication is enabled.</span>
            <span class="mt-1 block text-sm text-muted-foreground">
                Your account requires a code from your authenticator app when you sign in.
            </span>
        </div>

        @if (count($recoveryCodes) > 0)
            <div class="mb-6 space-y-3" x-data="{ showCodes: {{ session('status') === 'Two-factor authentication enabled.' || session('success') ? 'true' : 'false' }} }">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="block text-sm font-medium text-foreground">Recovery codes</span>
                        <span class="block text-sm text-muted-foreground">
                            Store these in a secure location. Each code can be used once if you lose your authenticator.
                        </span>
                    </div>
                    <button
                        type="button"
                        x-on:click="showCodes = !showCodes"
                        class="{{ $secondaryButtonClass }}"
                    >
                        <span x-show="!showCodes">View recovery codes</span>
                        <span x-show="showCodes" x-cloak>Hide recovery codes</span>
                    </button>
                </div>

                <div x-show="showCodes" x-cloak class="space-y-3">
                    <div class="grid grid-cols-2 gap-2 rounded-div bg-muted p-4 font-mono text-sm text-foreground">
                        @foreach ($recoveryCodes as $code)
                            <span>{{ $code }}</span>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ $urls['regenerateRecoveryCodes'] }}">
                        @csrf
                        <button type="submit" class="{{ $secondaryButtonClass }}">
                            Regenerate recovery codes
                        </button>
                    </form>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ $urls['disable'] }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="{{ $destructiveButtonClass }}">
                Disable two-factor authentication
            </button>
        </form>
    @elseif ($pendingSetup)
        <div class="mb-6 rounded-div border border-border bg-muted/50 p-4">
            <span class="block text-sm font-medium text-foreground">Finish enabling two-factor authentication</span>
            <span class="mt-1 block text-sm text-muted-foreground">
                Scan the following QR code using your authenticator application, then enter the 6-digit code to confirm.
            </span>
        </div>

        @if ($qrCodeSvg)
            <div class="mb-6 flex justify-center">
                <div class="rounded-div border border-border bg-card p-4">
                    {!! $qrCodeSvg !!}
                </div>
            </div>
        @endif

        @if ($manualSetupKey)
            <div class="mb-6 space-y-2">
                <span class="block text-sm font-medium text-foreground">Or enter this setup key manually</span>
                <div
                    class="flex items-stretch overflow-hidden rounded-div border border-border"
                    x-data="{ copied: false }"
                >
                    <input
                        type="text"
                        readonly
                        value="{{ $manualSetupKey }}"
                        class="w-full bg-input-bg px-3 py-2 font-mono text-sm text-input-text outline-none"
                    >
                    <button
                        type="button"
                        class="cursor-pointer border-l border-border px-3 text-sm text-muted-foreground hover:bg-muted hover:text-foreground"
                        x-on:click="navigator.clipboard.writeText(@js($manualSetupKey)).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
                    >
                        <span x-show="!copied">Copy</span>
                        <span x-show="copied" x-cloak>Copied</span>
                    </button>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ $urls['confirm'] }}" class="mb-6 space-y-3">
            @csrf
            <label for="two-factor-code" class="block text-sm font-medium text-foreground">
                Authentication code
            </label>
            <input
                id="two-factor-code"
                type="text"
                name="code"
                inputmode="numeric"
                pattern="[0-9]*"
                maxlength="6"
                autocomplete="one-time-code"
                required
                autofocus
                placeholder="000000"
                class="{{ $inputClass }}"
            >
            @error('code', 'confirmTwoFactorAuthentication')
                <x-form.validation-error :value="$message" />
            @enderror
            @error('code')
                <x-form.validation-error :value="$message" />
            @enderror
            <button type="submit" class="{{ $primaryButtonClass }}">
                Confirm and enable
            </button>
        </form>

        <form method="POST" action="{{ $urls['disable'] }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="{{ $secondaryButtonClass }}">
                Cancel setup
            </button>
        </form>
    @else
        <div class="mb-6 rounded-div border border-border bg-muted/50 p-4">
            <span class="block text-sm text-muted-foreground">
                When two-factor authentication is enabled, you will be prompted for a code from your authenticator app when you sign in.
            </span>
        </div>

        <form method="POST" action="{{ $urls['enable'] }}">
            @csrf
            <button type="submit" class="{{ $primaryButtonClass }}">
                Enable two-factor authentication
            </button>
        </form>
    @endif
</div>

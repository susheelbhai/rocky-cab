@props([
    'codes' => [],
])

<div class="rounded-div border border-border bg-card p-6">
    <div class="mb-4">
        <h3 class="text-lg font-medium text-foreground">2FA Recovery Codes</h3>
        <p class="mt-1 text-sm text-muted-foreground">
            Recovery codes let you regain access if you lose your 2FA device. Store them in a secure password manager.
        </p>
    </div>

    <div x-data="{ copied: false }">
        {{-- Recovery codes grid --}}
        @if(count($codes) > 0)
            <div class="rounded-div bg-muted p-4">
                <div class="grid grid-cols-2 gap-2 font-mono text-sm text-foreground">
                    @foreach($codes as $code)
                        <div class="select-text">{{ $code }}</div>
                    @endforeach
                </div>
            </div>

            <p class="mt-3 text-xs text-muted-foreground">
                Each recovery code can be used once to access your account and will be removed after use.
                If you need more, click <span class="font-bold">Regenerate Recovery Codes</span> below.
            </p>

            {{-- Action buttons --}}
            <div class="mt-4 flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    @click="
                        const codes = @js(implode('\n', $codes));
                        navigator.clipboard.writeText(codes).then(() => {
                            copied = true;
                            setTimeout(() => copied = false, 2000);
                        });
                    "
                    class="cursor-pointer rounded-button bg-secondary px-4 py-2 text-sm font-medium text-secondary-foreground hover:bg-secondary/80"
                >
                    <span x-show="!copied">Copy Codes</span>
                    <span x-show="copied" x-cloak>Copied!</span>
                </button>

                <form method="POST" action="{{ route('two-factor.recovery-codes') }}">
                    @csrf
                    <button
                        type="submit"
                        class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        Regenerate Recovery Codes
                    </button>
                </form>
            </div>
        @else
            <div class="rounded-div bg-muted p-4">
                <p class="text-sm text-muted-foreground">No recovery codes available.</p>
            </div>
        @endif
    </div>
</div>

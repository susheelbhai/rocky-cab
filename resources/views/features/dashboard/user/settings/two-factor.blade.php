<x-layout.user.app-sidebar>
    <x-slot name="head">
        <title>Two-factor authentication - {{ config('app.name') }}</title>
    </x-slot>

    <div class="mx-auto my-8 max-w-2xl px-4">
        <x-auth.two-factor-settings-panel
            :twoFactorEnabled="$twoFactorEnabled"
            :requiresConfirmation="$requiresConfirmation"
            :pendingSetup="$pendingSetup"
            :qrCodeSvg="$qrCodeSvg"
            :manualSetupKey="$manualSetupKey"
            :recoveryCodes="$recoveryCodes"
            :urls="$urls"
        />
    </div>
</x-layout.user.app-sidebar>

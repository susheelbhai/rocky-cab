<x-layout.partner.app>
    <x-slot name="head">
        <title>Two-factor authentication - {{ config('app.name') }}</title>
    </x-slot>

    <div class="mx-auto max-w-2xl">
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
</x-layout.partner.app>

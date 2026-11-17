<x-layout.admin.app>
    <x-slot name="head">
        <title>Two-factor authentication - {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-auth.two-factor-settings-panel
            :twoFactorEnabled="$twoFactorEnabled"
            :requiresConfirmation="$requiresConfirmation"
            :pendingSetup="$pendingSetup"
            :qrCodeSvg="$qrCodeSvg"
            :manualSetupKey="$manualSetupKey"
            :recoveryCodes="$recoveryCodes"
            :urls="$urls"
        />
    </x-admin.page>
</x-layout.admin.app>

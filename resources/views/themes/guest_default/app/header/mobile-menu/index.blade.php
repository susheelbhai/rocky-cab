@if(config('versionSwitcher.theme.mobile_menu'))
    @include('themes.guest_default.app.header.mobile-menu.' . config('versionSwitcher.theme.mobile_menu'))
@endif

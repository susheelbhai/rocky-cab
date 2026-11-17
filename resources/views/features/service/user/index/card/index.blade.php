{{-- Card switcher — included inside a @foreach loop, receives $service and $idx --}}
@include('features.service.user.index.card.' . config('versionSwitcher.service.card', 'v1'))

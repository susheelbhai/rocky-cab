{{-- Card switcher — included inside a @foreach loop, receives $blog and $idx --}}
@include('features.blog.user.index.card.' . config('versionSwitcher.blog.card', 'v1'))

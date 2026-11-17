{{--
    User Auth Layout
    Mirrors: resources/js/layouts/user/auth-layout.tsx
    Theme: guest_default/auth/auth-simple-layout
--}}
@props([
    'title' => '',
    'description' => '',
])

@php
    $setting = \Illuminate\Support\Facades\View::getShared('setting');
@endphp

@include('themes.guest_default.auth.auth-simple-layout', [
    'title' => $title,
    'description' => $description,
    'setting' => $setting,
    'slot' => $slot,
    'head' => $head ?? '',
])

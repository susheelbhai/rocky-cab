{{--
    Partner Auth Layout
    Mirrors: resources/js/layouts/partner/auth-layout.tsx
    Theme: admin_default/auth/auth-card-layout
--}}
@props([
    'title' => '',
    'description' => '',
])

@php
    $setting = \Illuminate\Support\Facades\View::getShared('setting');
@endphp

@include('themes.admin_default.auth.auth-card-layout', [
    'title' => $title,
    'description' => $description,
    'setting' => $setting,
    'slot' => $slot,
    'head' => $head ?? '',
])

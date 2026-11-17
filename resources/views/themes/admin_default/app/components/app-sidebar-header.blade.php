{{--
    App Sidebar Header Component
    Renders the sidebar header with logo, app name, and collapse toggle button.
    Used inside app-sidebar-layout.

    Props:
        $setting - settings object with logo paths
        $dashboardUrl - URL for logo link (default: /dashboard)
--}}
@php
    $dashboardUrl = $dashboardUrl ?? url('/dashboard');
@endphp

<div class="flex items-center justify-between border-b border-border px-4 py-3">
    {{-- Logo + App Name --}}
    <a href="{{ $dashboardUrl }}" class="flex items-center gap-2 cursor-pointer overflow-hidden">
        @relativeInclude('app-logo', ['size' => 'md', 'setting' => $setting ?? null])
    </a>

    {{-- Collapse Toggle Button --}}
    <button
        type="button"
        class="inline-flex h-7 w-7 cursor-pointer items-center justify-center rounded-button text-muted-foreground hover:bg-accent hover:text-accent-foreground focus:outline-none"
        aria-label="Toggle sidebar"
        @click="$dispatch('toggle-sidebar')"
    >
        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7M18 19l-7-7 7-7" />
        </svg>
        <span class="sr-only">Toggle Sidebar</span>
    </button>
</div>

@props([
    'type' => 'success',
    'message' => '',
])

@php
    $styles = [
        'success' => 'border-green-500 bg-green-50 text-green-700',
        'error' => 'border-red-500 bg-red-50 text-red-700',
        'warning' => 'border-yellow-500 bg-yellow-50 text-yellow-700',
        'info' => 'border-blue-500 bg-blue-50 text-blue-700',
    ];
    $icons = [
        'success' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'error' => '<circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>',
        'warning' => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>',
        'info' => '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>',
    ];
    $styleClass = $styles[$type] ?? $styles['success'];
    $iconPath = $icons[$type] ?? $icons['success'];
@endphp

@if($message)
<div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 5000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="fixed top-6 right-6 z-[9999] w-auto max-w-[320px] rounded-div border {{ $styleClass }} px-8 py-6 shadow-lg"
    role="alert"
>
    <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                {!! $iconPath !!}
            </svg>
            <span class="text-lg font-medium">{{ $message }}</span>
        </div>

        <button
            @click="show = false"
            type="button"
            class="cursor-pointer text-xs font-semibold opacity-70 hover:opacity-100"
            aria-label="Dismiss"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="6" x2="6" y2="18"/>
                <line x1="6" y1="6" x2="18" y2="18"/>
            </svg>
        </button>
    </div>
</div>
@endif

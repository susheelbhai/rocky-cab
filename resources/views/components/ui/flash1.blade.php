@props([
    'type' => 'success',
    'message' => '',
])

@php
    $styles = [
        'success' => 'border-success bg-success/10 text-success-foreground',
        'error' => 'border-destructive bg-destructive/10 text-destructive-foreground',
        'warning' => 'border-warning bg-warning/10 text-warning-foreground',
        'info' => 'border-primary bg-primary/10 text-primary-foreground',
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
    x-show="show"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    class="rounded-div border {{ $styleClass }} px-4 py-3"
    role="alert"
>
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                {!! $iconPath !!}
            </svg>
            <span class="text-sm font-medium">{{ $message }}</span>
        </div>

        <button
            @click="show = false"
            type="button"
            class="cursor-pointer opacity-70 hover:opacity-100"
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

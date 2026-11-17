@props(['text' => '', 'type' => 'info'])

@php
    $typeClasses = match($type) {
        'success' => 'bg-success text-success-foreground',
        'warning' => 'bg-warning text-warning-foreground',
        'destructive' => 'bg-destructive text-destructive-foreground',
        default => 'bg-primary text-primary-foreground',
    };
@endphp

<span class="inline-block rounded-div px-3 py-1 text-xs font-bold uppercase tracking-wide -rotate-2 {{ $typeClasses }}">
    {{ $text }}
</span>

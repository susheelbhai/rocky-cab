{{-- Color-coded category badge for notification type --}}
@props(['type' => ''])

@if ($type)
    @php
        $badgeColor = 'bg-muted text-muted-foreground';
        if (str_contains($type, 'contact')) $badgeColor = 'bg-primary/10 text-primary';
        elseif (str_contains($type, 'order')) $badgeColor = 'bg-success/10 text-success';
        elseif (str_contains($type, 'register') || str_contains($type, 'application')) $badgeColor = 'bg-warning/10 text-warning';
        elseif (str_contains($type, 'return') || str_contains($type, 'complaint')) $badgeColor = 'bg-destructive/10 text-destructive';
    @endphp
    <span {{ $attributes->merge(['class' => "inline-flex items-center rounded-button px-2 py-0.5 text-xs font-medium {$badgeColor}"]) }}>
        {{ ucwords(str_replace('_', ' ', $type)) }}
    </span>
@endif

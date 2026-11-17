@props([
    'enabled' => false,
])

@if($enabled)
    <span class="inline-flex items-center rounded-div border border-success bg-success/10 px-2 py-0.5 text-xs font-medium text-success-foreground">
        Enabled
    </span>
@else
    <span class="inline-flex items-center rounded-div bg-muted px-2 py-0.5 text-xs font-medium text-muted-foreground">
        Disabled
    </span>
@endif

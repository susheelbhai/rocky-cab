{{-- Clickable notification row for the notification index page --}}
@props([
    'notification' => [],
    'showRoute' => '#',
])

@php
    $isUnread = !($notification['read_at'] ?? null);
    $title = $notification['data']['title'] ?? ($notification['data']['message'] ?? 'Notification');
    $type = $notification['data']['type'] ?? '';
    $dateTime = $notification['created_date_time'] ?? '';
@endphp

<a href="{{ $showRoute }}"
   class="flex cursor-pointer items-center gap-4 px-4 py-3 transition-colors hover:bg-muted/60 {{ $isUnread ? 'bg-card' : 'bg-muted/30' }}">
    {{-- Unread indicator --}}
    <div class="flex-shrink-0">
        <x-notification.bell-icon :unread="$isUnread" />
    </div>

    {{-- Content --}}
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium {{ $isUnread ? 'text-foreground' : 'text-muted-foreground' }}">
                {{ $title }}
            </span>
            <x-notification.category-badge :type="$type" />
        </div>
        @if ($dateTime)
            <p class="mt-0.5 text-xs text-muted-foreground">{{ $dateTime }}</p>
        @endif
    </div>

    {{-- External link arrow --}}
    <div class="flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-muted-foreground/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
    </div>
</a>

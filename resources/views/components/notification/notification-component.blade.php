{{-- Single notification item with icon, title, message, timestamp, read status --}}
@props([
    'notification' => []
])

@php
    $icon = $notification['icon'] ?? null;
    $title = $notification['title'] ?? 'Notification';
    $message = $notification['message'] ?? '';
    $timestamp = $notification['timestamp'] ?? '';
    $read = $notification['read'] ?? false;
    $url = $notification['url'] ?? '#';
@endphp

<a
    href="{{ $url }}"
    class="cursor-pointer block px-4 py-3 hover:bg-accent transition-colors {{ !$read ? 'border-l-2 border-primary bg-accent/50' : 'bg-transparent' }}"
>
    <div class="flex items-start gap-3">
        {{-- Icon --}}
        @if($icon)
            <div class="flex-shrink-0 mt-0.5 text-muted-foreground">
                {!! $icon !!}
            </div>
        @else
            <div class="flex-shrink-0 mt-0.5 text-muted-foreground">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
            </div>
        @endif

        {{-- Content --}}
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-foreground truncate">{{ $title }}</p>
            @if($message)
                <p class="text-xs text-muted-foreground truncate">{{ $message }}</p>
            @endif
            @if($timestamp)
                <p class="text-xs text-muted-foreground mt-1">{{ $timestamp }}</p>
            @endif
        </div>

        {{-- Unread indicator dot --}}
        @if(!$read)
            <div class="flex-shrink-0 mt-2">
                <span class="block w-2 h-2 bg-primary rounded-full"></span>
            </div>
        @endif
    </div>
</a>

{{-- Notification bell icon with unread count badge --}}
@props(['count' => 0])

<div class="relative">
    <button
        @click="open = !open"
        class="relative flex items-center justify-center h-8 w-8 focus:outline-none cursor-pointer hover:bg-accent rounded-full"
        aria-label="Notifications"
    >
        {{-- Bell icon (Lucide bell) --}}
        <svg class="w-6 h-6 text-muted-foreground" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
        </svg>

        @if($count > 0)
            <span class="absolute -top-1 -right-1 bg-destructive text-destructive-foreground rounded-full text-xs w-5 h-5 flex items-center justify-center font-bold">
                {{ $count > 99 ? '99+' : $count }}
            </span>
        @endif
    </button>
</div>

{{-- Notification dropdown panel listing recent notifications --}}
@props([
    'notifications' => []
])

<div
    x-show="open"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-95"
    x-cloak
    class="rounded-div border border-border bg-card shadow-lg absolute right-0 top-full mt-2 w-80 z-50"
>
    {{-- Header --}}
    <div class="flex items-center justify-between px-4 py-3 border-b border-border">
        <h3 class="text-sm font-semibold text-card-foreground">Notifications</h3>
        <button
            type="button"
            class="cursor-pointer text-primary text-sm hover:underline"
            @click="$dispatch('mark-all-read')"
        >
            Mark all as read
        </button>
    </div>

    {{-- Body — scrollable notification list --}}
    <div class="max-h-80 overflow-y-auto divide-y divide-border">
        @forelse($notifications as $notification)
            @include('components.notification.notification-component', ['notification' => $notification])
        @empty
            <div class="px-4 py-6 text-center">
                <p class="text-sm text-muted-foreground">No notifications</p>
            </div>
        @endforelse
    </div>

    {{-- Footer --}}
    <div class="border-t border-border px-4 py-3 text-center">
        <a
            href="{{ $allNotificationsUrl ?? '#' }}"
            class="cursor-pointer text-primary text-sm hover:underline"
        >
            View all notifications
        </a>
    </div>
</div>

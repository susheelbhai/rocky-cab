{{-- Notification bell for authenticated users on the guest header (mirrors NotificationComponent.tsx) --}}
@php
    $webUser = auth()->user();
    $showGuestNotificationBell = $webUser && \Illuminate\Support\Facades\Route::has('notification.index');
    $unreadNotifications = [];
    $unreadCount = 0;
    $allNotificationsUrl = '#';

    if ($showGuestNotificationBell) {
        $unreadNotifications = $webUser->unreadNotifications()->take(10)->get()->map(function ($n) {
            $arr = $n->toArray();
            $arr['href'] = \Illuminate\Support\Facades\Route::has('notification.show')
                ? route('notification.show', $n->id)
                : '#';
            $arr['created_date_time'] = $n->created_at?->format('jS F Y, h:i A');

            return $arr;
        })->toArray();
        $unreadCount = count($unreadNotifications);
        $allNotificationsUrl = route('notification.index');
    }
@endphp

@if ($showGuestNotificationBell)
    <div class="relative" x-data="{ notifOpen: false }">
        <button
            @click="notifOpen = !notifOpen"
            class="relative flex h-8 w-8 cursor-pointer items-center justify-center rounded-full hover:bg-accent focus:outline-none"
            aria-label="Notifications"
        >
            <svg class="h-5 w-5 text-muted-foreground" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a3.001 3.001 0 01-5.714 0M6.5 8.25a5.25 5.25 0 1111 0c0 1.172.26 2.318.764 3.338.37.76.736 1.53.736 2.162 0 1.386-1.014 2.25-2.25 2.25H7.25c-1.236 0-2.25-.864-2.25-2.25 0-.632.366-1.402.736-2.162A8.96 8.96 0 006.5 8.25z" />
            </svg>
            @if ($unreadCount > 0)
                <span class="absolute -top-1 -right-1 min-w-[1.25rem] rounded-full bg-destructive px-1.5 text-center text-xs font-bold text-white">
                    {{ $unreadCount }}
                </span>
            @endif
        </button>

        <div
            x-show="notifOpen"
            x-cloak
            @click.outside="notifOpen = false"
            class="absolute right-0 z-50 mt-2 w-80 rounded-div border border-border bg-card shadow-lg"
        >
            <div class="border-b border-border p-4 font-semibold text-card-foreground">Unread Notifications</div>
            <ul class="max-h-72 divide-y divide-border overflow-y-auto">
                @forelse (array_slice($unreadNotifications, 0, 5) as $notification)
                    <li class="cursor-pointer p-4 text-sm hover:bg-muted">
                        <a href="{{ $notification['href'] ?? '#' }}" class="block cursor-pointer">
                            <span class="block font-medium text-card-foreground">{{ $notification['data']['title'] ?? 'Notification' }}</span>
                            <span class="block text-muted-foreground">{{ $notification['data']['data']['message'] ?? '' }}</span>
                            <span class="mt-1 block text-xs text-muted-foreground">{{ $notification['created_date_time'] ?? '' }}</span>
                        </a>
                    </li>
                @empty
                    <li class="p-4 text-center text-sm text-muted-foreground">No unread notifications</li>
                @endforelse
            </ul>
            <div class="flex justify-center border-t border-border p-2">
                <a href="{{ $allNotificationsUrl }}" class="cursor-pointer text-sm font-medium text-primary hover:underline">
                    See all notifications
                </a>
            </div>
        </div>
    </div>
@endif

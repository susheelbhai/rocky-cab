<x-layout.admin.app>
    <x-slot name="head">
        <title>Notifications | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        {{-- Header with Mark all as read --}}
        <div class="mb-4 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <x-notification.bell-icon :unread="true" />
                <h2 class="text-lg font-semibold text-foreground">All Notifications</h2>
            </div>
            @if (collect($data->items())->contains(fn ($n) => !$n['read_at']))
                <form method="POST" action="{{ route('admin.notification.mark-all-read') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer text-sm font-medium text-primary hover:underline">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        {{-- Notification List --}}
        <x-table.element.table-card>
            @if (count($data) === 0)
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <x-notification.bell-icon :unread="false" class="mb-3 h-10 w-10" />
                    <p class="text-muted-foreground">No notifications yet</p>
                </div>
            @else
                <div class="divide-y divide-border">
                    @foreach ($data as $n)
                        <x-notification.notification-row
                            :notification="$n"
                            :showRoute="route('admin.notification.show', $n['id'])"
                        />
                    @endforeach
                </div>
            @endif

            @if ($data->hasPages())
                <div class="border-t border-border px-4 py-3">
                    {{ $data->links() }}
                </div>
            @endif
        </x-table.element.table-card>
    </x-admin.page>
</x-layout.admin.app>

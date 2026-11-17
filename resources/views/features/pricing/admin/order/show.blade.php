<x-layout.admin.app>
    <x-slot name="head">
        <title>Pricing Order #{{ $data['id'] }} | {{ config('app.name') }}</title>
    </x-slot>

    @php
        $breadcrumb = trim(($data['category_title'] ?? '').' › '.($data['sub_category_title'] ?? ''), ' ›');
        $addressLine = collect([$data['address'], $data['city'], $data['state'], $data['pin_code']])->filter()->implode(', ');
        $otherStatuses = collect($data['statuses'])->reject(fn ($s) => $s === $data['status']);
    @endphp

    <x-admin.page>
        <x-table.type.responsive title="Order #{{ $data['id'] }}">
            <x-table.element.tbody>
                <x-table.element.tr>
                    <x-table.element.th data="Plan" />
                    <x-table.element.td>
                        @if ($breadcrumb)
                            <div class="text-xs text-muted-foreground uppercase">{{ $breadcrumb }}</div>
                        @endif
                        <div class="font-semibold">{{ $data['plan_title'] }}</div>
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Price" />
                    <x-table.element.td :data="$data['price']" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Status" />
                    <x-table.element.td>
                        <span class="rounded-button bg-muted px-2 py-1 text-xs capitalize text-muted-foreground">{{ $data['status'] }}</span>
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Name" />
                    <x-table.element.td :data="$data['name']" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Email" />
                    <x-table.element.td :data="$data['email']" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Phone" />
                    <x-table.element.td :data="$data['phone']" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Company" />
                    <x-table.element.td :data="$data['company'] ?: '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Address" />
                    <x-table.element.td :data="$addressLine ?: '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Notes" />
                    <x-table.element.td :data="$data['notes'] ?: '—'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Submitted" />
                    <x-table.element.td :data="$data['created_date_time']" />
                </x-table.element.tr>
            </x-table.element.tbody>
        </x-table.type.responsive>

        <div class="mt-4 rounded-div border border-border bg-card p-4">
            <div class="mb-3 text-sm font-semibold">Update Status</div>
            <div class="flex flex-wrap gap-2">
                @foreach ($otherStatuses as $status)
                    <form method="POST" action="{{ route('admin.pricing-order.status', $data['id']) }}">
                        @csrf
                        <input type="hidden" name="status" value="{{ $status }}">
                        <button type="submit" class="cursor-pointer rounded-button px-4 py-2 text-sm font-medium {{ $status === 'cancelled' ? 'bg-destructive text-destructive-foreground hover:bg-destructive/90' : 'bg-primary text-primary-foreground hover:bg-primary/90' }}">
                            Mark {{ $status }}
                        </button>
                    </form>
                @endforeach

                <form method="POST" action="{{ route('admin.pricing-order.destroy', $data['id']) }}" onsubmit="return confirm('Delete this order? This action cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="cursor-pointer rounded-button bg-destructive px-4 py-2 text-sm font-medium text-destructive-foreground hover:bg-destructive/90">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </x-admin.page>
</x-layout.admin.app>

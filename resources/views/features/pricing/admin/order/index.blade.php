<x-layout.admin.app>
    <x-slot name="head">
        <title>Pricing Orders | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Pricing Orders" addUrl="#">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Customer" />
                    <x-table.element.th data="Plan" />
                    <x-table.element.th data="Price" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Date" />
                    <x-table.element.th data="View" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td>
                            <div class="font-medium">{{ $i['name'] }}</div>
                            <div class="text-sm text-muted-foreground">{{ $i['email'] }}</div>
                            <div class="text-sm text-muted-foreground">{{ $i['phone'] }}</div>
                        </x-table.element.td>
                        <x-table.element.td :data="$i['plan_title']" />
                        <x-table.element.td :data="$i['price']" />
                        <x-table.element.td>
                            <span class="rounded-button bg-muted px-2 py-1 text-xs capitalize text-muted-foreground">{{ $i['status'] }}</span>
                        </x-table.element.td>
                        <x-table.element.td :data="$i['created_date']" />
                        <x-table.element.td>
                            <a href="{{ route('admin.pricing-order.show', $i['id']) }}" class="inline-flex cursor-pointer items-center gap-2 text-primary hover:underline">View</a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="6" data="No orders found." />
                    </x-table.element.tr>
                @endforelse
            </x-table.element.tbody>
        </x-table.type.responsive>

        <div class="mt-4">{{ $data->links() }}</div>
    </x-admin.page>
</x-layout.admin.app>

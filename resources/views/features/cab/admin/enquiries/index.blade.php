<x-layout.admin.app>
    <x-slot name="head">
        <title>Booking Enquiries | {{ config('app.name') }}</title>
    </x-slot>
    <x-admin.page>
        <div class="mb-4 rounded-div border border-border bg-card p-4">
            <form method="GET" action="{{ route('admin.cab.enquiries.index') }}" class="grid grid-cols-12 gap-4">
                <x-form.element.input1 name="status" :value="$filters['status'] ?? ''" label="Status" type="select" :options="$statusOptions" div="2" />
                <div class="col-span-12">
                    <button type="submit" class="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90">Filter</button>
                </div>
            </form>
            <form method="GET" action="{{ route('admin.cab.enquiries.export') }}" class="mt-4 grid grid-cols-12 gap-4">
                <x-form.element.input1 name="date_from" label="Export From" type="date" div="2" />
                <x-form.element.input1 name="date_to" label="Export To" type="date" div="2" />
                <div class="col-span-12">
                    <button type="submit" class="cursor-pointer rounded-button bg-secondary px-4 py-2 text-sm font-medium text-secondary-foreground hover:bg-secondary/90">Export</button>
                </div>
            </form>
        </div>
        <x-table.type.responsive title="Booking Enquiries" addUrl="#">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Name" />
                    <x-table.element.th data="Phone" />
                    <x-table.element.th data="Route" />
                    <x-table.element.th data="Trip" />
                    <x-table.element.th data="Travel Date" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Received" />
                    <x-table.element.th data="Action" />
                </x-table.element.tr>
            </x-table.element.thead>
            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="$i['name']" />
                        <x-table.element.td :data="$i['phone']" />
                        <x-table.element.td :data="$i['pickup_city'] . ' → ' . $i['drop_city']" />
                        <x-table.element.td :data="$i['trip_type_label']" />
                        <x-table.element.td :data="$i['travel_date'] . ' ' . $i['travel_time']" />
                        <x-table.element.td :data="$i['status_label']" />
                        <x-table.element.td :data="$i['created_date_time']" />
                        <x-table.element.td>
                            <a href="{{ route('admin.cab.enquiries.show', $i['id']) }}" class="cursor-pointer text-primary hover:underline">View</a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="8" data="No enquiries found." />
                    </x-table.element.tr>
                @endforelse
            </x-table.element.tbody>
        </x-table.type.responsive>
        @if ($data->hasPages())
            <div class="mt-4">
                {{ $data->links() }}
            </div>
        @endif
    </x-admin.page>
</x-layout.admin.app>

<x-layout.admin.app>
    <x-slot name="head">
        <title>View Enquiry | {{ config('app.name') }}</title>
    </x-slot>
    <div class="space-y-6">
        <x-admin.page>
            <x-table.type.responsive title="Enquiry Detail">
                <x-table.element.tbody>
            <x-table.element.tr>
                <x-table.element.th data="Name" />
                <x-table.element.td :data="$data['name']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Phone" />
                <x-table.element.td :data="$data['phone']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Pickup" />
                <x-table.element.td :data="$data['pickup_city']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Drop" />
                <x-table.element.td :data="$data['drop_city']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Route" />
                <x-table.element.td :data="$data['route']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Vehicle" />
                <x-table.element.td :data="$data['vehicle']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Trip Type" />
                <x-table.element.td :data="$data['trip_type_label']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Travel Date" />
                <x-table.element.td :data="$data['travel_date']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Travel Time" />
                <x-table.element.td :data="$data['travel_time']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Message" />
                <x-table.element.td :data="$data['message']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Status" />
                <x-table.element.td :data="$data['status_label']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Received" />
                <x-table.element.td :data="$data['created_date_time']" />
            </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.td colspan="2">
                        <div class="flex gap-2 py-3">
                        <form action="{{ route('admin.cab.enquiries.destroy', $data['id']) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                @click="if(!confirm('Are you sure you want to delete this? This action cannot be undone.')) $event.preventDefault()"
                                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-destructive px-4 text-sm font-medium text-destructive-foreground hover:bg-destructive/90">
                                Delete
                            </button>
                        </form>
                        </div>
                    </x-table.element.td>
                </x-table.element.tr>
                </x-table.element.tbody>
            </x-table.type.responsive>
        </x-admin.page>

        <x-form.type.standard title="Change Status" action="{{ route('admin.cab.enquiries.status', $data['id']) }}" submitName="Update Status">
            @method('patch')
            <x-form.element.input1 name="status" :value="$data['status']" label="Status" type="select" :options="$statusOptions" required="required" div="2" />
        </x-form.type.standard>
    </div>
</x-layout.admin.app>

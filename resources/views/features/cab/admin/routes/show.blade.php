<x-layout.admin.app>
    <x-slot name="head">
        <title>View Route | {{ config('app.name') }}</title>
    </x-slot>
    <x-admin.page>
        <x-table.type.responsive title="Route Detail">
            <x-table.element.tbody>
            <x-table.element.tr>
                <x-table.element.th data="Route" />
                <x-table.element.td :data="$data['title']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Slug" />
                <x-table.element.td :data="$data['slug']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Distance" />
                <x-table.element.td :data="$data['distance_label']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Duration" />
                <x-table.element.td :data="$data['duration_label']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Starting Fare" />
                <x-table.element.td :data="$data['starting_fare_formatted']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Description" />
                <x-table.element.td :data="$data['description']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Travel Tips" />
                <x-table.element.td :data="$data['travel_tips']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Sort Order" />
                <x-table.element.td :data="$data['sort_order']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Featured" />
                <x-table.element.td :data="$data['is_featured'] == 1 ? 'Yes' : 'No'" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Status" />
                <x-table.element.td :data="$data['is_active'] == 1 ? 'Active' : 'Inactive'" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Created" />
                <x-table.element.td :data="$data['created_date_time']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Fares" />
                <x-table.element.td>
                    @forelse ($data['fares'] as $fare)
                        <div>{{ $fare['vehicle'] }}: {{ $fare['amount_formatted'] }}</div>
                    @empty
                        <span class="text-muted-foreground">No fares set.</span>
                    @endforelse
                </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.td colspan="2">
                    <div class="flex gap-2 py-3">
                        <a href="{{ route('admin.cab.routes.edit', $data['id']) }}"
                           class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Edit Detail
                        </a>
                        <form action="{{ route('admin.cab.routes.destroy', $data['id']) }}" method="POST" class="inline">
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
</x-layout.admin.app>

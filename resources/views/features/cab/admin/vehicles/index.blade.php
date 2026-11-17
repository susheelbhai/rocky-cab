<x-layout.admin.app>
    <x-slot name="head">
        <title>Cab Vehicles | {{ config('app.name') }}</title>
        @vite(['resources/js/sortable-table.js'])
    </x-slot>
    <x-admin.page>
        <x-table.element.sortable-wrapper :reorderUrl="route('admin.cab.vehicles.reorder')">
            <x-table.type.responsive title="Cab Vehicles" :addUrl="route('admin.cab.vehicles.create')">
                <x-table.element.thead>
                    <x-table.element.tr>
                        <x-table.element.th data="" />
                        <x-table.element.th data="Name" />
                        <x-table.element.th data="Category" />
                        <x-table.element.th data="Seats" />
                        <x-table.element.th data="Rate / km" />
                        <x-table.element.th data="Image" />
                        <x-table.element.th data="Status" />
                        <x-table.element.th data="Action" />
                    </x-table.element.tr>
                </x-table.element.thead>
                <tbody data-sortable-body>
                    @forelse ($data as $i)
                        <tr data-id="{{ $i['id'] }}" class="border-t border-border transition-colors hover:bg-muted/40">
                            <td class="p-3">
                                <span data-sort-handle class="cursor-grab text-muted-foreground hover:text-foreground active:cursor-grabbing">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="12" r="1"/><circle cx="9" cy="5" r="1"/><circle cx="9" cy="19" r="1"/><circle cx="15" cy="12" r="1"/><circle cx="15" cy="5" r="1"/><circle cx="15" cy="19" r="1"/></svg>
                                </span>
                            </td>
                            <td class="p-3">{{ $i['name'] }}</td>
                            <td class="p-3">{{ $i['category_label'] }}</td>
                            <td class="p-3">{{ $i['seats'] }}</td>
                            <td class="p-3">{{ $i['rate_per_km_formatted'] }}</td>
                            <td class="p-3">
                                <img src="{{ $i['display_img'] }}" class="h-8 w-8 rounded-div object-cover" alt="">
                            </td>
                            <td class="p-3">
                                @if ($i['is_active'] == 1)
                                    <x-ui.badge title="Active" type="primary" />
                                @else
                                    <x-ui.badge title="Not Active" type="danger" />
                                @endif
                            </td>
                            <td class="p-3">
                                <a href="{{ route('admin.cab.vehicles.show', $i['id']) }}" class="cursor-pointer text-primary hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-border">
                            <td colspan="8" class="p-3">
                                <div class="py-4 text-center text-muted-foreground">No vehicles found.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.type.responsive>
        </x-table.element.sortable-wrapper>
        @if ($data->hasPages())
            <div class="mt-4">
                {{ $data->links() }}
            </div>
        @endif
    </x-admin.page>
</x-layout.admin.app>

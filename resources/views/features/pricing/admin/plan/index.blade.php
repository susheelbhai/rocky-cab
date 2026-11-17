<x-layout.admin.app>
    <x-slot name="head">
        <title>Pricing Plans | {{ config('app.name') }}</title>
        @vite(['resources/js/sortable-table.js'])
    </x-slot>

    <x-admin.page>
        <x-table.element.sortable-wrapper :reorderUrl="route('admin.pricing-plan.reorder')">
            <x-table.type.responsive title="Pricing Plans" :addUrl="route('admin.pricing-plan.create')">
                <x-table.element.thead>
                    <x-table.element.tr>
                        <x-table.element.th data="" />
                        <x-table.element.th data="Title" />
                        <x-table.element.th data="Sub-Category" />
                        <x-table.element.th data="Price" />
                        <x-table.element.th data="Popular" />
                        <x-table.element.th data="Features" />
                        <x-table.element.th data="Status" />
                        <x-table.element.th data="View" />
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
                            <td class="p-3">{{ $i['title'] }}</td>
                            <td class="p-3">{{ $i['sub_category'] }}</td>
                            <td class="p-3">₹{{ $i['price'] }} {{ $i['price_suffix'] }}</td>
                            <td class="p-3">{{ $i['is_popular'] == 1 ? 'yes' : '—' }}</td>
                            <td class="p-3">{{ $i['features_count'] }}</td>
                            <td class="p-3">
                                @if ($i['is_active'] == 1)
                                    <x-ui.badge title="Active" type="primary" />
                                @else
                                    <x-ui.badge title="Not Active" type="danger" />
                                @endif
                            </td>
                            <td class="p-3">
                                <a href="{{ route('admin.pricing-plan.show', $i['id']) }}" class="cursor-pointer inline-flex items-center gap-2 text-primary hover:underline">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr class="border-t border-border">
                            <td colspan="8" class="p-3">
                                <div class="py-4 text-center">
                                    <span class="text-muted-foreground">No plans found.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </x-table.type.responsive>
        </x-table.element.sortable-wrapper>
    </x-admin.page>
</x-layout.admin.app>

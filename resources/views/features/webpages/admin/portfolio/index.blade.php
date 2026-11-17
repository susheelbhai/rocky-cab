<x-layout.admin.app>
    <x-slot name="head">
        <title> All Portfolio | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="All Portfolios" :addUrl="route('admin.portfolio.create')">
            <x-slot name="status">
                <x-table.element.search-input placeholder="Search by name or URL..." />
            </x-slot>

            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Name" />
                    <x-table.element.th data="Url" />
                    <x-table.element.th data="Logo" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Action" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="$i['name']" />
                        <x-table.element.td :data="$i['url']" />
                        <x-table.element.td>
                            <img src="{{ asset($i->logo) }}" class="h-8 w-auto rounded-div object-contain" alt="">
                        </x-table.element.td>
                        <x-table.element.td>
                            @if ($i->is_active == 1)
                                <x-ui.badge title="Active" type="primary" />
                            @else
                                <x-ui.badge title="Not Active" type="danger" />
                            @endif
                        </x-table.element.td>
                        <x-table.element.td>
                            <a href="{{ route('admin.portfolio.show', $i->id) }}" class="cursor-pointer inline-flex items-center gap-2 text-primary hover:underline">
                                View
                            </a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="6">
                            <div class="py-4 text-center">
                                <span class="text-muted-foreground">No portfolio items found.</span>
                                <p class="mt-1 text-sm text-muted-foreground">Click "Add New" to create one.</p>
                            </div>
                        </x-table.element.td>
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
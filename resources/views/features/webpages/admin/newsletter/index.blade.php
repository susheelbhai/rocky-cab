<x-layout.admin.app>
    <x-slot name="head">
        <title>Newsletter | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Newsletter" addUrl="#">
            <x-slot name="status">
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.newsletter.export') }}"
                       class="inline-flex cursor-pointer items-center gap-2 rounded-button bg-primary px-3 py-2 text-sm font-medium text-primary-foreground shadow-sm transition-colors hover:bg-primary/90">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                        Export
                    </a>
                    <x-table.element.search-input placeholder="Search by email..." />
                </div>
            </x-slot>

            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="ID" />
                    <x-table.element.th data="Email" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Subscribed On" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="(string) $i['id']" />
                        <x-table.element.td :data="$i['email']" />
                        <x-table.element.td>
                            @if ($i['is_active'] == 1)
                                <x-ui.badge title="Active" type="primary" />
                            @else
                                <x-ui.badge title="Not Active" type="danger" />
                            @endif
                        </x-table.element.td>
                        <x-table.element.td :data="$i['created_date']" />
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="4">
                            <span class="text-muted-foreground">No subscribers found.</span>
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

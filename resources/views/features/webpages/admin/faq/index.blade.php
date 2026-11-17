<x-layout.admin.app>
    <x-slot name="head">
        <title> FAQs | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="FAQs" :addUrl="route('admin.faq.create')">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Question" />
                    <x-table.element.th data="Category" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Created" />
                    <x-table.element.th data="View" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="$i['question'] ?? ''" />
                        <x-table.element.td :data="$i['category']['title'] ?? '-'" />
                        <x-table.element.td>
                            @if ($i['is_active'] == 1)
                                <x-ui.badge title="Active" type="primary" />
                            @else
                                <x-ui.badge title="Not Active" type="danger" />
                            @endif
                        </x-table.element.td>
                        <x-table.element.td :data="$i['created_date']" />
                        <x-table.element.td>
                            <a href="{{ route('admin.faq.show', $i['id']) }}" class="cursor-pointer inline-flex items-center gap-2 text-primary hover:underline">
                                View
                            </a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="5">
                            <div class="py-4 text-center">
                                <span class="text-muted-foreground">No FAQs found.</span>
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

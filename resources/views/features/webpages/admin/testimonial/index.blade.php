<x-layout.admin.app>
    <x-slot name="head">
        <title> All Testimonial | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="All Testimonials" :addUrl="route('admin.testimonial.create')">
            <x-slot name="status">
                <x-table.element.search-input placeholder="Search by name or organisation..." />
            </x-slot>

            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Name" />
                    <x-table.element.th data="Desgnation" />
                    <x-table.element.th data="Organisation" />
                    <x-table.element.th data="Message" />
                    <x-table.element.th data="Image" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Action" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="$i['name']" />
                        <x-table.element.td :data="$i['designation']" />
                        <x-table.element.td :data="$i['organisation']" />
                        <x-table.element.td :data="Str::limit($i['message'] ?? '', 80)" />
                        <x-table.element.td>
                            <img src="{{ $i['image'] }}" class="h-8 w-8 rounded-div object-cover" alt="">
                        </x-table.element.td>
                        <x-table.element.td :data="$i['is_active'] == 1 ? 'Active' : 'Not Active'" />
                        <x-table.element.td>
                            <a href="{{ route('admin.testimonial.show', $i['id']) }}" class="cursor-pointer inline-flex items-center gap-2 text-primary hover:underline">
                                View
                            </a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="7">
                            <div class="py-4 text-center">
                                <span class="text-muted-foreground">No testimonials found.</span>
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
<x-layout.admin.app>
    <x-slot name="head">
        <title>View Vehicle | {{ config('app.name') }}</title>
    </x-slot>
    <x-admin.page>
        <x-table.type.responsive title="Vehicle Detail">
            <x-table.element.tbody>
            <x-table.element.tr>
                <x-table.element.th data="Name" />
                <x-table.element.td :data="$data['name']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Slug" />
                <x-table.element.td :data="$data['slug']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Category" />
                <x-table.element.td :data="$data['category_label']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Seats" />
                <x-table.element.td :data="$data['seats']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Luggage Capacity" />
                <x-table.element.td :data="$data['luggage_capacity']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Air Conditioned" />
                <x-table.element.td :data="$data['has_ac'] == 1 ? 'Yes' : 'No'" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Rate per km" />
                <x-table.element.td :data="$data['rate_per_km_formatted']" />
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Description" />
                <x-table.element.td :data="$data['description']" />
            </x-table.element.tr>
            @foreach (['features' => 'Features', 'inclusions' => 'Inclusions', 'exclusions' => 'Exclusions'] as $key => $title)
                <x-table.element.tr>
                    <x-table.element.th :data="$title" />
                    <x-table.element.td :data="implode(', ', $data[$key])" />
                </x-table.element.tr>
            @endforeach
            <x-table.element.tr>
                <x-table.element.th data="Image" />
                <x-table.element.td>
                    <img src="{{ $data['display_img'] }}" class="h-16 w-16 rounded-div object-cover" alt="">
                </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Gallery" />
                <x-table.element.td>
                    <div class="flex flex-wrap gap-2">
                        @foreach ((array) $data['gallery_images'] as $image)
                            <img src="{{ is_array($image) ? ($image['url'] ?? '') : $image }}" class="h-16 w-16 rounded-div object-cover" alt="">
                        @endforeach
                    </div>
                </x-table.element.td>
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
                <x-table.element.td colspan="2">
                    <div class="flex gap-2 py-3">
                        <a href="{{ route('admin.cab.vehicles.edit', $data['id']) }}"
                           class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Edit Detail
                        </a>
                        <form action="{{ route('admin.cab.vehicles.destroy', $data['id']) }}" method="POST" class="inline">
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

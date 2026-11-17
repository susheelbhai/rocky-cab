<x-layout.admin.app>
    <x-slot name="head">
        <title>Hero Sliders | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Hero Sliders" :addUrl="route('admin.hero-slider.create')">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="#" />
                    <x-table.element.th data="Image" />
                    <x-table.element.th data="Heading" />
                    <x-table.element.th data="Badge" />
                    <x-table.element.th data="Order" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Action" />
                    <x-table.element.th data="Delete" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i => $item)
                    <x-table.element.tr>
                        <x-table.element.td :data="$i + 1" />
                        <x-table.element.td>
                            @if ($item->background_image)
                                <img src="{{ $item->background_image }}" class="h-12 w-20 rounded-div object-cover" alt="">
                            @endif
                        </x-table.element.td>
                        <x-table.element.td :data="$item->heading" />
                        <x-table.element.td :data="$item->badge_text ?? '—'" />
                        <x-table.element.td :data="$item->sort_order" />
                        <x-table.element.td>
                            @if ($item->is_active)
                                <x-ui.badge title="Active" type="primary" />
                            @else
                                <x-ui.badge title="Inactive" type="danger" />
                            @endif
                        </x-table.element.td>
                        <x-table.element.td>
                            <a href="{{ route('admin.hero-slider.show', $item->id) }}" class="cursor-pointer text-primary hover:underline">View</a>
                            <a href="{{ route('admin.hero-slider.edit', $item->id) }}" class="cursor-pointer ml-2 text-primary hover:underline">Edit</a>
                        </x-table.element.td>
                        <x-table.element.td>
                            <form action="{{ route('admin.hero-slider.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this slider? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer rounded-button bg-destructive px-3 py-1.5 text-sm text-destructive-foreground hover:bg-destructive/90">
                                    Delete
                                </button>
                            </form>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="8" data="No Data Found" />
                    </x-table.element.tr>
                @endforelse
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>

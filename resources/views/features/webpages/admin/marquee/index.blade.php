<x-layout.admin.app>
    <x-slot name="head">
        <title>Marquee | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Marquee" :addUrl="route('admin.marquee.create')">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="Text" />
                    <x-table.element.th data="URL" />
                    <x-table.element.th data="Target" />
                    <x-table.element.th data="Order" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="Edit" />
                    <x-table.element.th data="Delete" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $item)
                    <x-table.element.tr>
                        <x-table.element.td :data="$item->text" />
                        <x-table.element.td :data="$item->url ?? '—'" />
                        <x-table.element.td :data="$item->target" />
                        <x-table.element.td :data="$item->sort_order" />
                        <x-table.element.td>
                            @if ($item->is_active == 1)
                                <x-ui.badge title="Active" type="primary" />
                            @else
                                <x-ui.badge title="Inactive" type="danger" />
                            @endif
                        </x-table.element.td>
                        <x-table.element.td>
                            <a href="{{ route('admin.marquee.edit', $item->id) }}" class="cursor-pointer text-primary hover:underline">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
                            </a>
                        </x-table.element.td>
                        <x-table.element.td>
                            <form action="{{ route('admin.marquee.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Delete this marquee item? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="cursor-pointer text-destructive hover:text-destructive/80">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" x2="10" y1="11" y2="17"/><line x1="14" x2="14" y1="11" y2="17"/></svg>
                                </button>
                            </form>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="7" data="No Data Found" />
                    </x-table.element.tr>
                @endforelse
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>

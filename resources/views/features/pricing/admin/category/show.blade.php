<x-layout.admin.app>
    <x-slot name="head">
        <title>Pricing Category Detail | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Pricing Category">
            <x-table.element.tbody>
                <x-table.element.tr>
                    <x-table.element.th data="Title" />
                    <x-table.element.td :data="$data->title" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Slug" />
                    <x-table.element.td :data="$data->slug" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Sub-Categories" />
                    <x-table.element.td :data="$data->sub_categories_count" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Status" />
                    <x-table.element.td :data="$data->is_active == 1 ? 'Active' : 'Inactive'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Created" />
                    <x-table.element.td :data="$data->created_date" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.td colspan="2">
                        <a href="{{ route('admin.pricing-category.edit', $data->id) }}" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">Edit Detail</a>
                    </x-table.element.td>
                </x-table.element.tr>
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>

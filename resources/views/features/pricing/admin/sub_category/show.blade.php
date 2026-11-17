<x-layout.admin.app>
    <x-slot name="head">
        <title>Pricing Sub-Category Detail | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Pricing Sub-Category">
            <x-table.element.tbody>
                <x-table.element.tr>
                    <x-table.element.th data="Category" />
                    <x-table.element.td :data="$data->category?->title" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Title" />
                    <x-table.element.td :data="$data->title" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Slug" />
                    <x-table.element.td :data="$data->slug" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Short Description" />
                    <x-table.element.td :data="$data->short_description" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Default" />
                    <x-table.element.td :data="$data->is_default == 1 ? 'yes' : 'no'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Plans" />
                    <x-table.element.td :data="$data->plans_count" />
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
                        <a href="{{ route('admin.pricing-sub-category.edit', $data->id) }}" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">Edit Detail</a>
                    </x-table.element.td>
                </x-table.element.tr>
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>

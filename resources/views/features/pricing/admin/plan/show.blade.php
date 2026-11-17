<x-layout.admin.app>
    <x-slot name="head">
        <title>Pricing Plan Detail | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Pricing Plan">
            <x-table.element.tbody>
                <x-table.element.tr>
                    <x-table.element.th data="Category › Sub-Category" />
                    <x-table.element.td>{{ $data->subCategory?->category?->title }} › {{ $data->subCategory?->title }}</x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Title" />
                    <x-table.element.td :data="$data->title" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Description" />
                    <x-table.element.td :data="$data->description" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Price" />
                    <x-table.element.td>
                        @if ($data->old_price)
                            <span class="mr-2 text-muted-foreground line-through">₹{{ $data->old_price }}</span>
                        @endif
                        <span class="font-semibold">₹{{ $data->price }}</span> {{ $data->price_suffix }}
                    </x-table.element.td>
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Most Popular" />
                    <x-table.element.td :data="$data->is_popular == 1 ? 'yes' : 'no'" />
                </x-table.element.tr>
                <x-table.element.tr>
                    <x-table.element.th data="Features" />
                    <x-table.element.td>
                        <ul class="list-inside list-disc">
                            @foreach (($data->features ?? []) as $f)
                                <li>{{ $f }}</li>
                            @endforeach
                        </ul>
                    </x-table.element.td>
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
                        <a href="{{ route('admin.pricing-plan.edit', $data->id) }}" class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">Edit Detail</a>
                    </x-table.element.td>
                </x-table.element.tr>
            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>
</x-layout.admin.app>

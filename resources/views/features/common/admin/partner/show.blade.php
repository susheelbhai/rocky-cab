<x-layout.admin.app>
    <x-slot name="head">
        <title> View Partner | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="Partner Detail">
            <x-table.element.tbody>
            <x-table.element.tr>
                <x-table.element.th data="Name"/>
                <x-table.element.td :data="$data->name"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Email"/>
                <x-table.element.td :data="$data->email"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Phone"/>
                <x-table.element.td :data="$data->phone"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Image"/>
                <x-table.element.td>
                    <img src="{{ $data['profile_pic'] }}" class="h-16 w-16 rounded-div object-cover" alt="">
                </x-table.element.td>
            </x-table.element.tr>
                
            <x-table.element.tr>
                <x-table.element.th data="Two-Factor Authentication" />
                <x-table.element.td>
                    @if ($data->two_factor_secret)
                        <x-ui.badge title="Enabled" type="primary" />
                    @else
                        <x-ui.badge title="Disabled" type="danger" />
                    @endif
                </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.td colspan="2">
                    <div class="py-3">
                        <a href="{{ route('admin.partner.edit', $data['id']) }}"
                            class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Edit Detail
                        </a>
                    </div>
                </x-table.element.td>
            </x-table.element.tr>

            </x-table.element.tbody>
        </x-table.type.responsive>
    </x-admin.page>

</x-layout.admin.app>

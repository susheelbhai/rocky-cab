<x-layout.admin.app>
    <x-slot name="head">
        <title> View Blog | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-table.type.responsive title="View Blog Detail">
            <x-table.element.tbody>

            <x-table.element.tr>
                <x-table.element.th data="Title"/>
                <x-table.element.td :data="$data->title"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Category"/>
                <x-table.element.td :data="$data->category"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Author"/>
                <x-table.element.td :data="$data->author"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Tags"/>
                <x-table.element.td :data="$data->tags"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Short Description"/>
                <x-table.element.td :data="$data->short_description"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Long Description 1"/>
                <x-table.element.td > {!! $data->long_description1 !!} </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Long Description 2"/>
                <x-table.element.td > {!! $data->long_description2 !!} </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Long Description 3"/>
                <x-table.element.td > {!! $data->long_description3 !!} </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Highlighted Text 1"/>
                <x-table.element.td > {!! $data->highlighted_text1 !!} </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Highlighted Text 2"/>
                <x-table.element.td > {!! $data->highlighted_text2 !!} </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Image"/>
                <x-table.element.td>
                    <img src="{{ asset($data->display_img) }}" class="h-16 w-16 rounded-div object-cover" alt="">
                </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Ad Image"/>
                <x-table.element.td>
                    <img src="{{ asset($data->ad_img) }}" class="h-16 w-16 rounded-div object-cover" alt="">
                </x-table.element.td>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Ad URL"/>
                <x-table.element.td :data="$data->ad_url"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.th data="Status"/>
                <x-table.element.td :data="($data->is_active) ? 'Active' : 'Not Active'"/>
            </x-table.element.tr>
            <x-table.element.tr>
                <x-table.element.td colspan="2">
                    <div class="flex gap-2 py-3">
                        <a href="{{ route('admin.blog.edit', $data['id']) }}"
                           class="inline-flex h-9 cursor-pointer items-center justify-center rounded-button bg-primary px-4 text-sm font-medium text-primary-foreground hover:bg-primary/90">
                            Edit Detail
                        </a>
                        <form action="{{ route('admin.blog.destroy', $data->id) }}" method="POST" class="inline">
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

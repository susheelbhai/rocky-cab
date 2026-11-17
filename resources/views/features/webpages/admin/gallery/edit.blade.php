<x-layout.admin.app>
    <x-slot name="head">
        <title> Edit Gallery | {{ config('app.name') }}</title>
    </x-slot>

    <x-admin.page>
        <x-form.type.standard title="Edit Gallery" action="{{ route('admin.gallery.update', $data['id']) }}" method="POST" submitName="Save">
            @method('patch')
            <x-form.element.input1 name="title" label="Title" type="text" required="required" :value="old('title', $data['title'] ?? '')" div="1" />
            <x-form.element.input1 name="description" label="Description" type="textarea" :value="old('description', $data['description'] ?? '')" div="1" />

            <div class="col-span-12">
                <label class="text-sm font-medium text-foreground">Existing Images</label>
                @if (!empty($data['images']) && count($data['images']) > 0)
                    <div class="mt-2 flex flex-wrap gap-2">
                        @foreach ($data['images'] as $img)
                            <img src="{{ $img }}" class="h-20 w-20 rounded-div object-cover" alt="">
                        @endforeach
                    </div>
                @else
                    <div class="mt-2 text-sm text-muted-foreground">-</div>
                @endif
            </div>

            <x-form.element.input1 name="images" label="Add Images" type="images" div="1" />
        </x-form.type.standard>
    </x-admin.page>
</x-layout.admin.app>

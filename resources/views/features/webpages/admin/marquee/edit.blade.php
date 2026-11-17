<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Marquee | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Edit Marquee" action="{{ route('admin.marquee.update', $data->id) }}">
        @method('PUT')
        <x-form.element.input1 name="text" label="Text" type="text" required="required" :value="$data->text" div="1" />
        <x-form.element.input1 name="url" label="URL (optional)" type="url" :value="$data->url" div="2" />
        <x-form.element.input1 name="target" label="Target" type="select" :options="collect([['label' => 'Same Window', 'value' => '_self'], ['label' => 'New Tab', 'value' => '_blank']])" :value="$data->target" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="$data->sort_order" div="2" />
        <x-form.element.input1 name="is_active" label="Status" type="switch" :value="$data->is_active" />
    </x-form.type.standard>
</x-layout.admin.app>

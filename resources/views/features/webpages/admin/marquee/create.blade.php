<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Marquee | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Create Marquee" action="{{ route('admin.marquee.store') }}">
        <x-form.element.input1 name="text" label="Text" type="text" required="required" div="1" />
        <x-form.element.input1 name="url" label="URL (optional)" type="url" div="2" />
        <x-form.element.input1 name="target" label="Target" type="select" :options="collect([['label' => 'Same Window', 'value' => '_self'], ['label' => 'New Tab', 'value' => '_blank']])" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="0" div="2" />
        <x-form.element.input1 name="is_active" label="Status" type="switch" :value="1" />
    </x-form.type.standard>
</x-layout.admin.app>

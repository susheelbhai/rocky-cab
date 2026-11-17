<x-layout.admin.app>
    <x-slot name="head">
        <title>Create City | {{ config('app.name') }}</title>
    </x-slot>
    <x-form.type.standard title="Create City" action="{{ route('admin.cab.cities.store') }}">
        <x-form.element.input1 name="name" label="Name" type="text" required="required" div="2" />
        <x-form.element.input1 name="slug" label="Slug" type="text" div="2" />
        <x-form.element.input1 name="sort_order" :value="0" label="Sort Order" type="number" div="2" />
        <x-form.element.input1 name="is_active" :value="1" label="Active" type="switch" />
    </x-form.type.standard>
</x-layout.admin.app>

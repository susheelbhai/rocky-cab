<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Pricing Category | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Create Pricing Category" action="{{ route('admin.pricing-category.store') }}">
        <x-form.element.input1 name="title" label="Title" type="text" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="1" />
    </x-form.type.standard>
</x-layout.admin.app>

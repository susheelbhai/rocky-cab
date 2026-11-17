<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Pricing Sub-Category | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Create Pricing Sub-Category" action="{{ route('admin.pricing-sub-category.store') }}">
        <x-form.element.input1 name="pricing_category_id" label="Category" type="select" :options="$categories" div="2" required="required" />
        <x-form.element.input1 name="title" label="Title" type="text" div="2" required="required" />
        <x-form.element.input1 name="short_description" label="Short Description" type="textarea" div="1" />
        <x-form.element.input1 name="is_default" label="Default (landing sub-category)" type="switch" :value="0" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="1" />
    </x-form.type.standard>
</x-layout.admin.app>

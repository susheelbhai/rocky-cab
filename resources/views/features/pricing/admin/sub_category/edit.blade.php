<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Pricing Sub-Category | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Edit Pricing Sub-Category" action="{{ route('admin.pricing-sub-category.update', $data['id']) }}">
        @method('patch')
        <x-form.element.input1 name="pricing_category_id" label="Category" type="select" :options="$categories" :value="$data['pricing_category_id']" div="2" required="required" />
        <x-form.element.input1 name="title" label="Title" type="text" :value="$data['title']" div="2" required="required" />
        <x-form.element.input1 name="short_description" label="Short Description" type="textarea" :value="$data['short_description'] ?? ''" div="1" />
        <x-form.element.input1 name="is_default" label="Default (landing sub-category)" type="switch" :value="$data['is_default'] ?? 0" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="$data['sort_order'] ?? 0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="$data['is_active'] ?? 1" />
    </x-form.type.standard>
</x-layout.admin.app>

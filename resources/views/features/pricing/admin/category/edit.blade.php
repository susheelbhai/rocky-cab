<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Pricing Category | {{ config('app.name') }}</title>
    </x-slot>

    <x-form.type.standard title="Edit Pricing Category" action="{{ route('admin.pricing-category.update', $data['id']) }}">
        @method('patch')
        <x-form.element.input1 name="title" label="Title" type="text" :value="$data['title']" div="2" />
        <x-form.element.input1 name="sort_order" label="Sort Order" type="number" :value="$data['sort_order'] ?? 0" div="2" />
        <x-form.element.input1 name="is_active" label="Active" type="switch" :value="$data['is_active'] ?? 1" />
    </x-form.type.standard>
</x-layout.admin.app>

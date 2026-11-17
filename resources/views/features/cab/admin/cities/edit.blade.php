<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit City | {{ config('app.name') }}</title>
    </x-slot>
    <x-form.type.standard title="Edit City" action="{{ route('admin.cab.cities.update', $data['id']) }}">
        @method('put')
        <x-form.element.input1 name="name" :value="$data['name']" label="Name" type="text" required="required" div="2" />
        <x-form.element.input1 name="slug" :value="$data['slug']" label="Slug" type="text" div="2" />
        <x-form.element.input1 name="sort_order" :value="$data['sort_order'] ?? 0" label="Sort Order" type="number" div="2" />
        <x-form.element.input1 name="is_active" :value="$data['is_active'] ?? 1" label="Active" type="switch" />
    </x-form.type.standard>
</x-layout.admin.app>

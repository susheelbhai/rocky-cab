<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Vehicle | {{ config('app.name') }}</title>
    </x-slot>
    <x-form.type.standard title="Edit Vehicle" action="{{ route('admin.cab.vehicles.update', $data['id']) }}">
        @method('put')
        <x-form.element.input1 name="name" :value="$data['name']" label="Name" type="text" required="required" div="2" />
        <x-form.element.input1 name="slug" :value="$data['slug']" label="Slug" type="text" div="2" />
        <x-form.element.input1 name="category" :value="$data['category']" label="Category" type="select" :options="$categoryOptions" required="required" div="2" />
        <x-form.element.input1 name="seats" :value="$data['seats']" label="Seats" type="number" required="required" div="2" />
        <x-form.element.input1 name="luggage_capacity" :value="$data['luggage_capacity'] ?? 0" label="Luggage Capacity" type="number" div="2" />
        <x-form.element.input1 name="rate_per_km" :value="$data['rate_per_km']" label="Rate per km" type="number" required="required" div="2" />
        <x-form.element.input1 name="description" :value="$data['description'] ?? ''" label="Description" type="textarea" div="1" />
        @include('features.cab.admin.vehicles._list-field', ['name' => 'features', 'label' => 'Features', 'items' => $data['features']])
        @include('features.cab.admin.vehicles._list-field', ['name' => 'inclusions', 'label' => 'Inclusions', 'items' => $data['inclusions']])
        @include('features.cab.admin.vehicles._list-field', ['name' => 'exclusions', 'label' => 'Exclusions', 'items' => $data['exclusions']])
        <x-form.element.input1 name="image" :value="$data['image'] ?? ''" label="Image" type="image" div="2" />
        <x-form.element.input1 name="gallery" label="Gallery (replaces existing when uploaded)" type="images" div="2" />
        <x-form.element.input1 name="sort_order" :value="$data['sort_order'] ?? 0" label="Sort Order" type="number" div="2" />
        <x-form.element.input1 name="has_ac" :value="$data['has_ac'] ?? 1" label="Air Conditioned" type="switch" />
        <x-form.element.input1 name="is_featured" :value="$data['is_featured'] ?? 0" label="Featured" type="switch" />
        <x-form.element.input1 name="is_active" :value="$data['is_active'] ?? 1" label="Active" type="switch" />
    </x-form.type.standard>
</x-layout.admin.app>

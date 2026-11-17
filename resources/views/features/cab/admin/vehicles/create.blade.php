<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Vehicle | {{ config('app.name') }}</title>
    </x-slot>
    <x-form.type.standard title="Create Vehicle" action="{{ route('admin.cab.vehicles.store') }}">
        <x-form.element.input1 name="name" label="Name" type="text" required="required" div="2" />
        <x-form.element.input1 name="slug" label="Slug" type="text" div="2" />
        <x-form.element.input1 name="category" label="Category" type="select" :options="$categoryOptions" required="required" div="2" />
        <x-form.element.input1 name="seats" label="Seats" type="number" required="required" div="2" />
        <x-form.element.input1 name="luggage_capacity" :value="0" label="Luggage Capacity" type="number" div="2" />
        <x-form.element.input1 name="rate_per_km" label="Rate per km" type="number" required="required" div="2" />
        <x-form.element.input1 name="description" label="Description" type="textarea" div="1" />
        @include('features.cab.admin.vehicles._list-field', ['name' => 'features', 'label' => 'Features', 'items' => []])
        @include('features.cab.admin.vehicles._list-field', ['name' => 'inclusions', 'label' => 'Inclusions', 'items' => []])
        @include('features.cab.admin.vehicles._list-field', ['name' => 'exclusions', 'label' => 'Exclusions', 'items' => []])
        <x-form.element.input1 name="image" label="Image" type="image" div="2" />
        <x-form.element.input1 name="gallery" label="Gallery" type="images" div="2" />
        <x-form.element.input1 name="sort_order" :value="0" label="Sort Order" type="number" div="2" />
        <x-form.element.input1 name="has_ac" :value="1" label="Air Conditioned" type="switch" />
        <x-form.element.input1 name="is_featured" :value="0" label="Featured" type="switch" />
        <x-form.element.input1 name="is_active" :value="1" label="Active" type="switch" />
    </x-form.type.standard>
</x-layout.admin.app>

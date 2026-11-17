<x-layout.admin.app>
    <x-slot name="head">
        <title>Create Route | {{ config('app.name') }}</title>
    </x-slot>
    <x-form.type.standard title="Create Route" action="{{ route('admin.cab.routes.store') }}">
        <x-form.element.input1 name="pickup_city_id" label="Pickup City" type="select-source" :options="$pickupCitySource" required="required" div="2" />
        <x-form.element.input1 name="drop_city_id" label="Drop City" type="select-source" :options="$dropCitySource" required="required" div="2" />
        <x-form.element.input1 name="slug" label="Slug" type="text" div="2" />
        <x-form.element.input1 name="distance_km" label="Distance (km)" type="number" required="required" div="2" />
        <x-form.element.input1 name="duration_minutes" label="Duration (minutes)" type="number" required="required" div="2" />
        <x-form.element.input1 name="starting_fare" label="Starting Fare" type="number" required="required" div="2" />
        <x-form.element.input1 name="description" label="Description" type="textarea" required="required" div="1" />
        <x-form.element.input1 name="travel_tips" label="Travel Tips" type="textarea" div="1" />
        <x-form.element.input1 name="sort_order" :value="0" label="Sort Order" type="number" div="2" />
        <x-form.element.input1 name="is_featured" :value="0" label="Featured" type="switch" />
        <x-form.element.input1 name="is_active" :value="1" label="Active" type="switch" />
    </x-form.type.standard>
</x-layout.admin.app>

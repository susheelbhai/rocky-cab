<x-layout.admin.app>
    <x-slot name="head">
        <title>Edit Route | {{ config('app.name') }}</title>
    </x-slot>
    <div class="space-y-6">
        <x-form.type.standard title="Edit Route" action="{{ route('admin.cab.routes.update', $data['id']) }}">
            @method('put')
            <x-form.element.input1 name="pickup_city_id" :value="$data['pickup_city_id']" label="Pickup City" type="select-source" :options="$pickupCitySource" required="required" div="2" />
            <x-form.element.input1 name="drop_city_id" :value="$data['drop_city_id']" label="Drop City" type="select-source" :options="$dropCitySource" required="required" div="2" />
            <x-form.element.input1 name="slug" :value="$data['slug']" label="Slug" type="text" div="2" />
            <x-form.element.input1 name="distance_km" :value="$data['distance_km']" label="Distance (km)" type="number" required="required" div="2" />
            <x-form.element.input1 name="duration_minutes" :value="$data['duration_minutes']" label="Duration (minutes)" type="number" required="required" div="2" />
            <x-form.element.input1 name="starting_fare" :value="$data['starting_fare']" label="Starting Fare" type="number" required="required" div="2" />
            <x-form.element.input1 name="description" :value="$data['description'] ?? ''" label="Description" type="textarea" required="required" div="1" />
            <x-form.element.input1 name="travel_tips" :value="$data['travel_tips'] ?? ''" label="Travel Tips" type="textarea" div="1" />
            <x-form.element.input1 name="sort_order" :value="$data['sort_order'] ?? 0" label="Sort Order" type="number" div="2" />
            <x-form.element.input1 name="is_featured" :value="$data['is_featured'] ?? 0" label="Featured" type="switch" />
            <x-form.element.input1 name="is_active" :value="$data['is_active'] ?? 1" label="Active" type="switch" />
        </x-form.type.standard>

        <x-form.type.standard title="Fare Matrix" action="{{ route('admin.cab.routes.fares.sync', $data['id']) }}" submitName="Save Fares">
            @method('put')
            @forelse ($fares as $index => $fare)
                <x-form.element.input1 name="fares[{{ $index }}][vehicle_id]" :value="$fare['vehicle_id']" type="hidden" label="" div="1" />
                <x-form.element.input1 name="fares[{{ $index }}][amount]" :value="$fare['amount'] ?? ''" :label="$fare['vehicle_name']" type="number" required="required" div="2" />
            @empty
                <div class="col-span-12 text-muted-foreground">No vehicles available. Create a vehicle first.</div>
            @endforelse
        </x-form.type.standard>
    </div>
</x-layout.admin.app>

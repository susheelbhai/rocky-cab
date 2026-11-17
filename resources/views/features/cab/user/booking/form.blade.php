{{-- Booking form — Blade twin of pages/cab/user/booking/BookingForm.tsx. Expects $booking = {defaults, pickupSource, dropSource, vehicleSource, tripTypeOptions} --}}
@php
    $bookingDefaults = $booking['defaults'] ?? [];
@endphp
<x-form.type.standard title="Book Your Cab" :action="route('cab.booking.store')" submitName="Book Now">
    <x-form.element.input1 type="hidden" name="cab_route_id" label="" :value="$bookingDefaults['cab_route_id'] ?? ''" div="1" />
    <x-form.element.input1 type="text" name="name" label="Name" required="required" div="2" />
    <x-form.element.input1 type="tel" name="phone" label="Phone" required="required" div="2" />
    <x-form.element.input1 type="select-source" name="pickup_city_id" label="Pickup City" required="required" :options="$booking['pickupSource'] ?? []" :value="$bookingDefaults['pickup_city_id'] ?? ''" div="2" />
    <x-form.element.input1 type="select-source" name="drop_city_id" label="Drop City" required="required" :options="$booking['dropSource'] ?? []" :value="$bookingDefaults['drop_city_id'] ?? ''" div="2" />
    <x-form.element.input1 type="date-picker" name="travel_date" label="Travel Date" required="required" div="2" />
    <x-form.element.input1 type="time-picker" name="travel_time" label="Travel Time" required="required" div="2" />
    <x-form.element.input1 type="select" name="trip_type" label="Trip Type" required="required" :options="$booking['tripTypeOptions'] ?? []" :value="$bookingDefaults['trip_type'] ?? ''" div="2" />
    <x-form.element.input1 type="select-source" name="vehicle_id" label="Vehicle" :options="$booking['vehicleSource'] ?? []" :value="$bookingDefaults['vehicle_id'] ?? ''" div="2" />
</x-form.type.standard>

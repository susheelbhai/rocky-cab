{{-- Cab home / booking — v1: centered card embedding the quick booking form. Expects $data = {citySource, vehicleSource, tripTypeOptions} --}}
@php
    $booking = [
        'defaults' => [],
        'pickupSource' => $data['citySource'] ?? [],
        'dropSource' => $data['citySource'] ?? [],
        'vehicleSource' => $data['vehicleSource'] ?? [],
        'tripTypeOptions' => $data['tripTypeOptions'] ?? [],
    ];
@endphp
<section id="booking" class="bg-background2 py-10">
    <x-container>
        <div class="mx-auto max-w-3xl">
            @include('features.cab.user.booking.form', ['booking' => $booking])
        </div>
    </x-container>
</section>

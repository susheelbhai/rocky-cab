{{-- Service Card v4 — Row card (compact horizontal with accent bar) --}}
<x-cards.row-card :item="$service" :href="route('serviceDetail', $service->slug)" />

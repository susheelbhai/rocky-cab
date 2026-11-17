{{-- Service Card v5 — Expandable item (accordion-style) --}}
<x-cards.expandable-item :item="$service" :href="route('serviceDetail', $service->slug)" :index="$idx" />

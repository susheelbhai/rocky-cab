{{-- v1 — per-km rate table, then one fare card per featured route (vehicle rows + disclaimer), then a booking CTA. --}}
<x-layout.user.app>
    <x-slot name="head">
        <title>Cab Fares | {{ config('app.name') }}</title>
    </x-slot>

    <x-container class="py-12 text-foreground">
        <h1 class="text-3xl font-bold">Cab Fares</h1>

        <section class="mt-8">
            <h2 class="text-xl font-semibold">Per-kilometre rates</h2>
            @if (count($perKmRates) === 0)
                <div class="mt-4 rounded-div border border-border bg-card p-6 text-muted-foreground">Rates are not available yet.</div>
            @else
                <div class="mt-4 overflow-x-auto rounded-div border border-border bg-card">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-muted text-muted-foreground">
                            <tr>
                                <th class="p-3">Vehicle</th>
                                <th class="p-3">Category</th>
                                <th class="p-3">Seats</th>
                                <th class="p-3">Rate per km</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perKmRates as $rate)
                                <tr class="border-t border-border">
                                    <td class="p-3">
                                        <a href="{{ route('cab.fleet.show', $rate['slug']) }}" class="cursor-pointer text-primary hover:underline">{{ $rate['name'] }}</a>
                                    </td>
                                    <td class="p-3">{{ $rate['category'] }}</td>
                                    <td class="p-3">{{ $rate['seats'] }}</td>
                                    <td class="p-3 font-medium">{{ $rate['rate_per_km_formatted'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="mt-12">
            <h2 class="text-xl font-semibold">Popular route fares</h2>
            @if (count($routeFares) === 0)
                <div class="mt-4 rounded-div border border-border bg-card p-6 text-muted-foreground">Route fares are not available yet.</div>
            @else
                <div class="mt-4 grid gap-6 md:grid-cols-2">
                    @foreach ($routeFares as $routeFare)
                        <div class="rounded-div border border-border bg-card p-6">
                            <div class="flex items-start justify-between gap-4">
                                <a href="{{ route('cab.routes.show', $routeFare['slug']) }}" class="cursor-pointer text-lg font-semibold text-primary hover:underline">{{ $routeFare['title'] }}</a>
                                <span class="text-sm text-muted-foreground">{{ $routeFare['distance_label'] }}</span>
                            </div>
                            @if (count($routeFare['fares']) === 0)
                                <div class="mt-4 text-sm text-muted-foreground">Fares for this route are not available yet.</div>
                            @else
                                <ul class="mt-4 divide-y divide-border text-sm">
                                    @foreach ($routeFare['fares'] as $fare)
                                        <li class="flex items-center justify-between py-2">
                                            <span>{{ $fare['vehicle'] }} <span class="text-muted-foreground">({{ $fare['category'] }})</span></span>
                                            <span class="font-medium">{{ $fare['amount_formatted'] }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                                @if (! empty($routeFare['fares'][0]['disclaimer']))
                                    <div class="mt-3 text-xs text-muted-foreground">{{ $routeFare['fares'][0]['disclaimer'] }}</div>
                                @endif
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        @if (! empty($disclaimer))
            <div class="mt-8 text-sm text-muted-foreground">{{ $disclaimer }}</div>
        @endif

        <div class="mt-10 text-center">
            <a href="{{ route('home') }}#booking"
                class="inline-flex cursor-pointer items-center justify-center rounded-button bg-primary px-6 py-3 font-medium text-primary-foreground hover:bg-primary/90">
                Request a booking
            </a>
        </div>
    </x-container>
</x-layout.user.app>

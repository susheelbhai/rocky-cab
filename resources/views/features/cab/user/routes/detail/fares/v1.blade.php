{{-- Cab Route Detail Fares v1 — fare table per vehicle with disclaimer --}}
@if (! empty($fareRows))
    <section class="pb-12">
        <x-container>
            <h2 class="mb-4 text-2xl font-bold">Fares</h2>
            <x-table.element.table-card>
                <table class="w-full text-left text-sm">
                    <x-table.element.thead>
                        <x-table.element.tr>
                            <x-table.element.th data="Vehicle" />
                            <x-table.element.th data="Category" />
                            <x-table.element.th data="Estimated Fare" />
                        </x-table.element.tr>
                    </x-table.element.thead>
                    <x-table.element.tbody>
                        @foreach ($fareRows as $row)
                            <x-table.element.tr>
                                <x-table.element.td :data="$row['vehicle']" />
                                <x-table.element.td :data="$row['category']" />
                                <x-table.element.td :data="$row['amount_formatted']" />
                            </x-table.element.tr>
                        @endforeach
                    </x-table.element.tbody>
                </table>
            </x-table.element.table-card>
            @if (! empty($fareRows[0]['disclaimer']))
                <p class="mt-3 text-sm text-muted-foreground">{{ $fareRows[0]['disclaimer'] }}</p>
            @endif
        </x-container>
    </section>
@endif

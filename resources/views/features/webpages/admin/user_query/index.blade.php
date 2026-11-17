<x-layout.admin.app>
    <x-slot name="head">
        <title>User Query | {{ config('app.name') }}</title>
    </x-slot>

    {{-- Export + Search (mirrors TSX) --}}
    <div class="mb-4 flex flex-wrap items-center justify-end gap-3">
        <a href="{{ route('admin.userQuery.export') }}" target="_blank" class="inline-flex cursor-pointer items-center gap-2 rounded-button border border-border bg-card px-4 py-2 text-sm font-medium text-card-foreground hover:bg-accent transition-colors">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
            Export
        </a>
        <form method="GET" action="{{ route('admin.userQuery.index') }}" class="relative">
            <svg class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search by name, email or phone..."
                class="h-9 w-64 rounded-button border border-input bg-input-bg pl-9 pr-3 text-sm text-input-text placeholder:text-muted-foreground focus:outline-none focus:ring-2 focus:ring-primary/20"
            />
        </form>
    </div>

    <x-table.element.table-card>
        <table class="w-full text-sm">
            <x-table.element.thead>
                <x-table.element.tr>
                    <x-table.element.th data="ID" />
                    <x-table.element.th data="Name" />
                    <x-table.element.th data="Subject" />
                    <x-table.element.th data="Phone" />
                    <x-table.element.th data="Status" />
                    <x-table.element.th data="View" />
                </x-table.element.tr>
            </x-table.element.thead>

            <x-table.element.tbody>
                @forelse ($data as $i)
                    <x-table.element.tr>
                        <x-table.element.td :data="(string) $i->id" />
                        <x-table.element.td :data="$i->name" />
                        <x-table.element.td :data="$i->subject ?? '—'" />
                        <x-table.element.td>
                            @if ($i->phone)
                                <a href="tel:{{ $i->phone }}" class="cursor-pointer text-primary underline">
                                    {{ $i->phone }}
                                </a>
                            @else
                                —
                            @endif
                        </x-table.element.td>
                        <x-table.element.td :data="$i->status->name ?? '—'" />
                        <x-table.element.td>
                            <a href="{{ route('admin.userQuery.show', $i->id) }}" class="cursor-pointer inline-flex items-center text-primary hover:text-primary/80">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </a>
                        </x-table.element.td>
                    </x-table.element.tr>
                @empty
                    <x-table.element.tr>
                        <x-table.element.td colspan="6">
                            <div class="py-4 text-center">
                                <span class="text-muted-foreground">No queries found.</span>
                            </div>
                        </x-table.element.td>
                    </x-table.element.tr>
                @endforelse
            </x-table.element.tbody>
        </table>

        @if ($data->hasPages())
            <div class="border-t border-border px-4 py-3">
                {{ $data->links() }}
            </div>
        @endif
    </x-table.element.table-card>
</x-layout.admin.app>

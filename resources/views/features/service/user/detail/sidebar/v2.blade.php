{{-- Service Detail Sidebar v2 — Feature cards with icons --}}
<aside class="md:col-span-1">
    <div class="sticky top-24 space-y-4">
        @if (count($features) > 0)
            @foreach (array_slice($features, 0, 5) as $feature)
                <div class="rounded-div border border-border bg-card p-4 transition-all hover:border-primary/30 hover:shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-div bg-primary/10">
                            <svg class="h-4 w-4 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <span class="text-sm font-medium text-foreground">{{ $feature }}</span>
                    </div>
                </div>
            @endforeach
        @endif

        <a href="#appointment" class="group flex w-full cursor-pointer items-center justify-between rounded-button bg-primary px-5 py-3.5 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
            Book Appointment
            <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>
    </div>
</aside>

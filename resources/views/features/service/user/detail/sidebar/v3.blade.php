{{-- Service Detail Sidebar v3 — CTA-focused with minimal features --}}
<aside class="md:col-span-1">
    <div class="sticky top-24 space-y-6">
        {{-- CTA card --}}
        <div class="rounded-div bg-primary p-6 text-primary-foreground shadow-lg">
            <h3 class="text-lg font-bold">Ready to get started?</h3>
            <p class="mt-2 text-sm text-primary-foreground/80">
                Schedule a consultation to discuss how this service can help you.
            </p>
            <a href="#appointment" class="mt-4 flex w-full cursor-pointer items-center justify-center rounded-button bg-primary-foreground py-3 text-sm font-bold text-primary transition hover:bg-primary-foreground/90">
                Book Now
            </a>
        </div>

        {{-- Features --}}
        @if (count($features) > 0)
            <div class="rounded-div border border-border bg-card p-5">
                <h4 class="mb-3 text-xs font-bold uppercase tracking-widest text-muted-foreground">Includes</h4>
                <ul class="space-y-2">
                    @foreach ($features as $feature)
                        <li class="flex items-center gap-2 text-sm text-foreground">
                            <div class="h-1.5 w-1.5 rounded-full bg-primary"></div>
                            {{ $feature }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</aside>

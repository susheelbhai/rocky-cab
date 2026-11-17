{{-- Service Detail Sidebar v1 — Features list + CTA button --}}
<aside class="md:col-span-1">
    <div class="sticky top-24 rounded-div border border-border bg-card p-6 shadow-sm">
        <h3 class="mb-4 text-lg font-bold">Key Benefits</h3>
        @if (count($features) > 0)
            <ul class="space-y-3">
                @foreach ($features as $feature)
                    <li class="flex items-start gap-3 text-sm text-muted-foreground">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-primary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @else
            <p class="text-sm text-muted-foreground">Personalized care and evidence-based approach for your specific needs.</p>
        @endif

        <a href="#appointment" class="mt-6 flex w-full cursor-pointer items-center justify-center rounded-button bg-primary py-3 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
            Book Appointment
        </a>
    </div>
</aside>

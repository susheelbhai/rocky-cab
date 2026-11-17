{{-- Version 4 — Minimal centered contact bar
     Phone, email, and address centered in a single line.
     Theme toggle on the right. Clean and subtle with muted background. --}}

<div class="relative z-50 hidden border-b border-border bg-muted/50 sm:block">
    <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-1.5 text-xs text-muted-foreground">
        {{-- Center: Contact items --}}
        <div class="flex flex-1 items-center justify-center gap-5">
            @if(config('app.phone'))
                <a href="tel:{{ config('app.phone') }}" class="inline-flex cursor-pointer items-center gap-1.5 transition-colors hover:text-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ config('app.phone') }}</span>
                </a>

                <span class="h-3 w-px bg-border"></span>
            @endif

            @if(config('app.email'))
                <span class="inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <x-ui.email-image-link color="475569" :font-size="12" class="transition-colors hover:text-primary" />
                </span>

                <span class="h-3 w-px bg-border"></span>
            @endif

            @if(config('app.address'))
                <span class="inline-flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ config('app.address') }}</span>
                </span>
            @endif
        </div>

        {{-- Right: Theme toggle --}}
        <x-starter-kit-appearance-toggle />
    </div>
</div>

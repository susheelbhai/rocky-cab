{{-- Version 1 — Light background with border
     Email + working hours on left, social icons + theme toggle on right.
     Rounded social icon buttons with hover lift effect. --}}

<div class="relative z-50 border-b border-border bg-primary/5 backdrop-blur dark:bg-background/80">
    <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-2 text-xs text-muted-foreground sm:text-sm">
        {{-- Left: Contact + Working hours --}}
        <div class="flex items-center gap-3 sm:gap-4">
            <span class="inline-flex items-center gap-2 font-normal text-foreground">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 opacity-80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <x-ui.email-image-link color="000000" :font-size="18" :font-weight="400" img-class="block h-[22px] w-auto max-w-[320px]" class="transition-colors hover:text-primary" />
            </span>

            <span class="hidden h-4 w-px bg-border md:inline-block"></span>

            <span class="hidden text-xs text-foreground/80 md:inline-block">
                Working:&nbsp;
                <span class="font-medium text-foreground">8:00am – 5:00pm</span>
            </span>
        </div>

        {{-- Right: Social icons + Theme toggle --}}
        <div class="flex items-center gap-3 sm:gap-4">
            <div class="hidden items-center gap-2 md:flex">
                @if(config('app.facebook'))
                    <a href="{{ config('app.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary">
                        <i class="fa-brands fa-facebook-f text-[11px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.twitter'))
                    <a href="{{ config('app.twitter') }}" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary">
                        <i class="fa-brands fa-x-twitter text-[11px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.linkedin'))
                    <a href="{{ config('app.linkedin') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary">
                        <i class="fa-brands fa-linkedin-in text-[11px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.instagram'))
                    <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary">
                        <i class="fa-brands fa-instagram text-[11px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.youtube'))
                    <a href="{{ config('app.youtube') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary">
                        <i class="fa-brands fa-youtube text-[11px]" aria-hidden="true"></i>
                    </a>
                @endif
            </div>

            <span class="hidden h-4 w-px bg-border md:inline-block"></span>

            <x-starter-kit-appearance-toggle />
        </div>
    </div>
</div>

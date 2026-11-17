{{-- Version 3 — Dark gradient with centered announcement
     Contact on left, announcement/marquee center, social icons + toggle on right.
     Bold gradient background from primary to a darker shade. --}}
@props(['announcement' => null])

<div class="relative z-50 hidden bg-gradient-to-r from-primary to-primary/80 text-primary-foreground sm:block dark:from-background dark:to-background dark:border-b dark:border-border dark:text-foreground">
    <div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-2 text-xs">
        {{-- Left: Phone + Email --}}
        <div class="flex items-center gap-4">
            @if(config('app.phone'))
                <a href="tel:{{ config('app.phone') }}" class="inline-flex cursor-pointer items-center gap-1.5 transition-opacity hover:opacity-80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                    <span>{{ config('app.phone') }}</span>
                </a>
            @endif
            <span class="inline-flex items-center gap-1.5">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <x-ui.email-image-link color="ffffff" :font-size="12" class="transition-opacity hover:opacity-80" />
            </span>
        </div>

        {{-- Center: Announcement --}}
        @if($announcement ?? config('app.announcement'))
            <div class="hidden flex-1 justify-center lg:flex">
                <span class="animate-pulse text-xs font-medium opacity-90">
                    {{ $announcement ?? config('app.announcement') }}
                </span>
            </div>
        @endif

        {{-- Right: Social circles + Theme toggle --}}
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-2">
                @if(config('app.facebook'))
                    <a href="{{ config('app.facebook') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-primary-foreground/10 text-primary-foreground/80 transition-all hover:bg-primary-foreground/20 hover:text-primary-foreground dark:bg-muted dark:text-muted-foreground dark:hover:bg-accent dark:hover:text-foreground">
                        <i class="fa-brands fa-facebook-f text-[10px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.twitter'))
                    <a href="{{ config('app.twitter') }}" target="_blank" rel="noopener noreferrer" aria-label="X (Twitter)" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-primary-foreground/10 text-primary-foreground/80 transition-all hover:bg-primary-foreground/20 hover:text-primary-foreground dark:bg-muted dark:text-muted-foreground dark:hover:bg-accent dark:hover:text-foreground">
                        <i class="fa-brands fa-x-twitter text-[10px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.linkedin'))
                    <a href="{{ config('app.linkedin') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-primary-foreground/10 text-primary-foreground/80 transition-all hover:bg-primary-foreground/20 hover:text-primary-foreground dark:bg-muted dark:text-muted-foreground dark:hover:bg-accent dark:hover:text-foreground">
                        <i class="fa-brands fa-linkedin-in text-[10px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.instagram'))
                    <a href="{{ config('app.instagram') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-primary-foreground/10 text-primary-foreground/80 transition-all hover:bg-primary-foreground/20 hover:text-primary-foreground dark:bg-muted dark:text-muted-foreground dark:hover:bg-accent dark:hover:text-foreground">
                        <i class="fa-brands fa-instagram text-[10px]" aria-hidden="true"></i>
                    </a>
                @endif
                @if(config('app.youtube'))
                    <a href="{{ config('app.youtube') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube" class="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-primary-foreground/10 text-primary-foreground/80 transition-all hover:bg-primary-foreground/20 hover:text-primary-foreground dark:bg-muted dark:text-muted-foreground dark:hover:bg-accent dark:hover:text-foreground">
                        <i class="fa-brands fa-youtube text-[10px]" aria-hidden="true"></i>
                    </a>
                @endif
            </div>

            <span class="h-3 w-px bg-primary-foreground/30 dark:bg-border"></span>

            <x-starter-kit-appearance-toggle />
        </div>
    </div>
</div>

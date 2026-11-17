{{-- About CTA v3 — Minimal (no CTA in original v3 design, this is a simple variant) --}}
<section class="py-12 md:py-16 bg-linear-to-r from-primary/5 via-card to-accent/5 border-t border-border">
    <x-container class="px-6 md:px-4">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <h3 class="text-2xl md:text-3xl font-bold">{{ $hero['cta_title'] ?? 'Ready to work with us?' }}</h3>
                <p class="text-muted-foreground mt-1">{{ $hero['cta_subtitle'] ?? "Let's build something meaningful together." }}</p>
            </div>
            <a href="#appointment" class="cursor-pointer">
                <button class="cursor-pointer rounded-button bg-primary px-8 py-3.5 text-sm font-bold uppercase tracking-wider text-primary-foreground transition-all hover:bg-primary/90 hover:shadow-lg hover:shadow-primary/20">
                    Get in Touch
                </button>
            </a>
        </div>
    </x-container>
</section>

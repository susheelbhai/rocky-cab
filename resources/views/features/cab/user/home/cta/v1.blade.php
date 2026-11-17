{{-- Cab home / cta — v1: full-width primary band with heading and Call / WhatsApp / Book Now buttons. Expects $data = {heading, description} --}}
@php
    $ctaPhone = (string) config('app.phone', '');
    $ctaWhatsapp = preg_replace('/\D/', '', (string) config('app.whatsapp', ''));
    $ctaGreeting = (string) ($whatsappGreeting ?? config('app.whatsapp_greeting', ''));
@endphp
<section class="bg-primary py-14 text-primary-foreground md:py-20">
    <x-container class="flex flex-col items-center gap-8 text-center md:flex-row md:justify-between md:text-left">
        <div class="max-w-xl">
            <h2 class="text-3xl font-bold md:text-4xl">{{ $data['heading'] }}</h2>
            @if (! empty($data['description']))
                <p class="mt-3 text-primary-foreground/80">{{ $data['description'] }}</p>
            @endif
        </div>
        <div class="flex flex-wrap justify-center gap-3">
            @if ($ctaPhone !== '')
                <a href="tel:{{ $ctaPhone }}" class="inline-flex cursor-pointer items-center gap-2 rounded-button bg-card px-5 py-3 font-semibold text-foreground transition hover:bg-card/90">
                    <i class="fa-solid fa-phone"></i>
                    <span>Call Now</span>
                </a>
            @endif
            @if ($ctaWhatsapp !== '')
                <a href="https://wa.me/{{ $ctaWhatsapp }}?text={{ rawurlencode($ctaGreeting) }}" target="_blank" rel="noopener noreferrer"
                   class="inline-flex cursor-pointer items-center gap-2 rounded-button bg-success px-5 py-3 font-semibold text-success-foreground transition hover:bg-success/90">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>WhatsApp</span>
                </a>
            @endif
            <a href="#booking" class="inline-flex cursor-pointer items-center gap-2 rounded-button border border-primary-foreground px-5 py-3 font-semibold transition hover:bg-primary-foreground hover:text-primary">
                <i class="fa-solid fa-calendar-check"></i>
                <span>Book Now</span>
            </a>
        </div>
    </x-container>
</section>

{{-- Cab home / booking — v2: booking card overlapping the hero bottom, with a call / WhatsApp strip beside the heading. Expects $data = {citySource, vehicleSource, tripTypeOptions} --}}
@php
    $booking = [
        'defaults' => [],
        'pickupSource' => $data['citySource'] ?? [],
        'dropSource' => $data['citySource'] ?? [],
        'vehicleSource' => $data['vehicleSource'] ?? [],
        'tripTypeOptions' => $data['tripTypeOptions'] ?? [],
    ];
    $bookingPhone = (string) config('app.phone', '');
    $bookingWhatsapp = preg_replace('/\D/', '', (string) config('app.whatsapp', ''));
    $bookingGreeting = (string) ($whatsappGreeting ?? config('app.whatsapp_greeting', ''));
@endphp
<section id="booking" class="relative z-10 -mt-12 scroll-mt-24 pb-12 md:-mt-20">
    <x-container>
        <div class="mx-auto max-w-5xl rounded-div border border-border bg-card p-6 text-card-foreground shadow-xl md:p-8">
            <div class="mb-6 flex flex-col gap-4 border-b border-border pb-5 md:flex-row md:items-center md:justify-between">
                <div>
                    <span class="text-xs font-semibold tracking-wider text-primary uppercase">Instant fare quote</span>
                    <h2 class="mt-1 text-2xl font-bold text-foreground md:text-3xl">Book Your Cab</h2>
                </div>
                @if ($bookingPhone !== '' || $bookingWhatsapp !== '')
                    <div class="flex flex-wrap gap-3">
                        @if ($bookingPhone !== '')
                            <a href="tel:{{ $bookingPhone }}"
                               class="inline-flex cursor-pointer items-center gap-2 rounded-button border border-primary px-4 py-2 text-sm font-medium text-primary transition hover:bg-primary hover:text-primary-foreground">
                                <i class="fa-solid fa-phone"></i>
                                <span>{{ $bookingPhone }}</span>
                            </a>
                        @endif
                        @if ($bookingWhatsapp !== '')
                            <a href="https://wa.me/{{ $bookingWhatsapp }}?text={{ rawurlencode($bookingGreeting) }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex cursor-pointer items-center gap-2 rounded-button bg-success px-4 py-2 text-sm font-medium text-success-foreground transition hover:bg-success/90">
                                <i class="fa-brands fa-whatsapp"></i>
                                <span>WhatsApp</span>
                            </a>
                        @endif
                    </div>
                @endif
            </div>
            @include('features.cab.user.booking.form', ['booking' => $booking])
        </div>
    </x-container>
</section>

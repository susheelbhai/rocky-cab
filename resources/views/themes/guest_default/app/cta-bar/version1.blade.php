{{-- CTA bar, version 1: Call and WhatsApp buttons. Fixed to the bottom below 768px, static from md up. --}}
@php
    $ctaPhone = (string) config('app.phone', '');
    $ctaWhatsappDigits = preg_replace('/\D/', '', (string) config('app.whatsapp', ''));
    $ctaMessage = ! empty($whatsappMessage) ? $whatsappMessage : ($whatsappGreeting ?? config('app.whatsapp_greeting', ''));
@endphp
@if ($ctaPhone !== '' || $ctaWhatsappDigits !== '')
    <div class="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-card p-3 md:static md:border-t-0 md:bg-background md:py-4">
        <div class="mx-auto flex max-w-[1320px] gap-3 px-1 md:justify-center">
            @if ($ctaPhone !== '')
                <a href="tel:{{ $ctaPhone }}"
                   class="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground md:flex-none">
                    <i class="fa-solid fa-phone"></i>
                    <span>Call</span>
                </a>
            @endif
            @if ($ctaWhatsappDigits !== '')
                <a href="https://wa.me/{{ $ctaWhatsappDigits }}?text={{ rawurlencode($ctaMessage) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-button bg-success px-4 py-2 text-sm font-medium text-success-foreground md:flex-none">
                    <i class="fa-brands fa-whatsapp"></i>
                    <span>WhatsApp</span>
                </a>
            @endif
        </div>
    </div>
    {{-- Spacer so the fixed bar never covers footer content on mobile --}}
    <div class="h-16 md:hidden" aria-hidden="true"></div>
@endif

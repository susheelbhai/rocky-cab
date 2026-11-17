/**
 * CTA bar, version 1: Call and WhatsApp buttons.
 * Fixed to the bottom of the viewport below 768px, static in the page flow from md up.
 */
import { usePage } from '@inertiajs/react';
import { MessageCircle, Phone } from 'lucide-react';

interface CtaBarPageProps {
    appData?: { phone?: string; whatsapp?: string };
    whatsappMessage?: string;
    whatsappGreeting?: string;
}

export default function CtaBarVersion1() {
    const { appData, whatsappMessage, whatsappGreeting } = usePage().props as unknown as CtaBarPageProps;

    const phone = appData?.phone ?? '';
    const whatsappDigits = (appData?.whatsapp ?? '').replace(/\D/g, '');
    const message = whatsappMessage || whatsappGreeting || '';

    if (!phone && !whatsappDigits) {
        return null;
    }

    return (
        <>
            <div className="fixed inset-x-0 bottom-0 z-40 border-t border-border bg-card p-3 md:static md:border-t-0 md:bg-background md:py-4">
                <div className="mx-auto flex max-w-[1320px] gap-3 px-1 md:justify-center">
                    {phone && (
                        <a
                            href={`tel:${phone}`}
                            className="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground md:flex-none"
                        >
                            <Phone className="h-4 w-4" />
                            <span>Call</span>
                        </a>
                    )}
                    {whatsappDigits && (
                        <a
                            href={`https://wa.me/${whatsappDigits}?text=${encodeURIComponent(message)}`}
                            target="_blank"
                            rel="noopener noreferrer"
                            className="flex flex-1 cursor-pointer items-center justify-center gap-2 rounded-button bg-success px-4 py-2 text-sm font-medium text-success-foreground md:flex-none"
                        >
                            <MessageCircle className="h-4 w-4" />
                            <span>WhatsApp</span>
                        </a>
                    )}
                </div>
            </div>
            {/* Spacer so the fixed bar never covers footer content on mobile */}
            <div className="h-16 md:hidden" aria-hidden="true" />
        </>
    );
}

/**
 * Google Map — the embed stays out of the page until the visitor scrolls,
 * moves, touches, types, or clicks. First paint and non-interactive crawlers
 * never see an iframe.
 */
import { usePage } from '@inertiajs/react';
import { useHasInteracted } from '@/hooks/use-has-interacted';

export default function GoogleMap() {
    const { appData } = usePage().props as { appData?: { google_map?: string } };
    const mapUrl = appData?.google_map;
    const showMap = useHasInteracted();

    if (!mapUrl) {
        return null;
    }

    return (
        <section className="w-full">
            {showMap ? (
                <iframe
                    src={mapUrl}
                    title="Office location on Google Maps"
                    width="100%"
                    height={400}
                    className="block h-[400px] w-full border-0"
                    style={{ border: 0 }}
                    allowFullScreen
                    loading="lazy"
                    referrerPolicy="no-referrer-when-downgrade"
                />
            ) : (
                <div className="flex h-[400px] w-full items-center justify-center bg-muted">
                    <p className="text-sm text-muted-foreground">Map loads when you scroll or interact</p>
                </div>
            )}
        </section>
    );
}

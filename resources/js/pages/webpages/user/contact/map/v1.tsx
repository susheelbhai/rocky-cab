// Contact Map v1 — embed loads after scroll, pointer, touch, key, or click.
import { useHasInteracted } from '@/hooks/use-has-interacted';
import { type ContactData } from '../types';

interface Props {
    contactData: ContactData;
}

export default function MapV1({ contactData }: Props) {
    const mapUrl = contactData.map_embad_url;
    const showMap = useHasInteracted();

    if (!mapUrl) {
        return null;
    }

    return (
        <div className="mt-10 lg:mt-12">
            <h3 className="mb-3 text-base font-semibold">Find us on the map</h3>
            <div className="overflow-hidden rounded-div border border-border bg-card shadow-[0_20px_45px_rgba(0,0,0,0.08)]">
                {showMap ? (
                    <iframe
                        src={mapUrl}
                        title="Office location on Google Maps"
                        width="100%"
                        height={380}
                        className="block h-[380px] w-full border-0"
                        style={{ border: 0 }}
                        loading="lazy"
                        allowFullScreen
                        referrerPolicy="no-referrer-when-downgrade"
                    />
                ) : (
                    <div className="flex h-[380px] w-full items-center justify-center bg-muted">
                        <p className="text-sm text-muted-foreground">Map loads when you scroll or interact</p>
                    </div>
                )}
            </div>
        </div>
    );
}

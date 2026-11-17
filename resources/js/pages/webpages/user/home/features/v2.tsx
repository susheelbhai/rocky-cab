import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';

export default function FeatureSection({ data }: any) {
    return (
        <section id="features" className="bg-muted/30 py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="grid items-center gap-10 md:grid-cols-5">
                    <div className="md:col-span-2">
                        <img src={getMediaUrl(data?.why_us_image_converted, data?.why_us_image, 'medium')} alt="Why us" className="w-full rounded-div shadow-lg" />
                    </div>
                    <div className="md:col-span-3">
                        <div className="flex items-center gap-3 mb-4">
                            <div className="h-1 w-8 rounded-full bg-primary" />
                            <span className="text-xs font-bold uppercase tracking-widest text-primary">Why Choose Us</span>
                        </div>
                        <h2 className="text-3xl font-black tracking-tight md:text-4xl">{data?.why_us_heading}</h2>
                        <div className="mt-5 prose prose-base max-w-none text-muted-foreground" dangerouslySetInnerHTML={{ __html: data?.why_us_description }} />
                    </div>
                </div>
            </Container>
        </section>
    );
}

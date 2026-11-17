import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';

export default function FeatureSection({ data }: any) {
    return (
        <section id="features" className="bg-background py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-4xl text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Why Choose Us</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-5xl">{data?.why_us_heading}</h2>
                    <div className="mx-auto mt-6 prose prose-base max-w-2xl text-muted-foreground" dangerouslySetInnerHTML={{ __html: data?.why_us_description }} />
                    {getMediaUrl(data?.why_us_image_converted, data?.why_us_image, 'medium') && (
                        <img src={getMediaUrl(data?.why_us_image_converted, data?.why_us_image, 'medium')} alt="Why us" className="mx-auto mt-10 w-full max-w-2xl rounded-div shadow-lg" />
                    )}
                </div>
            </Container>
        </section>
    );
}

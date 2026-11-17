import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';

export default function AboutSection({ data }: any) {
    return (
        <section id="about" className="bg-background py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-4xl text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">About Us</span>
                    <h2 className="mt-3 text-3xl font-black tracking-tight md:text-5xl">
                        {data?.about_heading}
                    </h2>
                    <div className="mx-auto mt-6 max-w-2xl prose prose-base text-muted-foreground prose-p:leading-relaxed md:prose-lg" dangerouslySetInnerHTML={{ __html: data?.about_description }} />

                    {getMediaUrl(data?.about_image_converted, data?.about_image, 'medium') && (
                        <div className="mt-10">
                            <img
                                src={getMediaUrl(data?.about_image_converted, data?.about_image, 'medium')}
                                alt="About"
                                className="mx-auto w-full max-w-2xl rounded-div shadow-lg"
                            />
                        </div>
                    )}
                </div>
            </Container>
        </section>
    );
}

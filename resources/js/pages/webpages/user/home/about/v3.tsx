import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';

export default function AboutSection({ data }: any) {
    return (
        <section id="about" className="bg-muted/30 py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="grid items-center gap-10 md:grid-cols-5">
                    {/* Image — takes 2 cols */}
                    <div className="relative md:col-span-2">
                        <div className="absolute -inset-3 rounded-div bg-primary/5 -rotate-2" />
                        <img
                            src={getMediaUrl(data?.about_image_converted, data?.about_image, 'medium')}
                            alt="About"
                            className="relative w-full rounded-div object-cover shadow-lg"
                        />
                    </div>

                    {/* Text — takes 3 cols */}
                    <div className="md:col-span-3">
                        <div className="flex items-center gap-3 mb-4">
                            <div className="h-1 w-8 rounded-full bg-primary" />
                            <span className="text-xs font-bold uppercase tracking-widest text-primary">About Us</span>
                        </div>
                        <h2 className="text-3xl font-black tracking-tight md:text-4xl">
                            {data?.about_heading}
                        </h2>
                        <div className="mt-5 prose prose-base max-w-none text-muted-foreground prose-p:leading-relaxed md:prose-lg" dangerouslySetInnerHTML={{ __html: data?.about_description }} />
                        <a href="#appointment" className="mt-6 inline-block cursor-pointer">
                            <button className="cursor-pointer rounded-button bg-primary px-6 py-3 text-sm font-bold text-primary-foreground transition hover:bg-primary/90">
                                Learn More
                            </button>
                        </a>
                    </div>
                </div>
            </Container>
        </section>
    );
}

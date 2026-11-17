import { Container } from '@/components/ui/layout/container';
import { getMediaUrl } from '@/lib/media-url';
import type { FeatureCard } from '../types';

interface Props {
    data: any;
    featureCards?: FeatureCard[];
}

export default function FeatureSection({ data, featureCards }: Props) {
    return (
        <section id="features" className="bg-background2 py-20 md:py-28">
            <Container className="grid items-center gap-12 px-4 md:grid-cols-2">
                {/* Content */}
                <div>
                    <span className="text-sm font-semibold tracking-wider text-primary uppercase">
                        Why Choose Us
                    </span>
                    <h2 className="mt-4 mb-6 text-3xl leading-tight font-bold md:text-4xl lg:text-5xl">
                        {data?.why_us_heading}
                    </h2>
                    <div
                        className="prose prose-sm max-w-none text-foreground md:prose-base prose-headings:text-foreground prose-p:mb-3 prose-p:text-foreground prose-li:text-foreground"
                        dangerouslySetInnerHTML={{
                            __html: data?.why_us_description,
                        }}
                    />

                    {/* Feature grid — data from controller */}
                    {featureCards && featureCards.length > 0 && (
                        <div className="mt-8 grid grid-cols-2 gap-4">
                            {featureCards.map((card, i) => (
                                <div key={i} className="rounded-div bg-card p-4 ring-1 ring-border">
                                    <span className="inline-block h-6 w-6 text-primary [&>svg]:h-full [&>svg]:w-full" dangerouslySetInnerHTML={{ __html: card.icon }} />
                                    <h3 className="mt-2 text-sm font-semibold">{card.title}</h3>
                                    <p className="mt-1 text-xs text-muted-foreground">{card.description}</p>
                                </div>
                            ))}
                        </div>
                    )}
                </div>

                {/* Image */}
                <div className="relative">
                    <img
                        src={getMediaUrl(data?.why_us_image_converted, data?.why_us_image, 'medium')}
                        alt="Why Choose Us"
                        width={800}
                        height={600}
                        className="w-full rounded-div shadow-lg ring-1 ring-border"
                    />
                </div>
            </Container>
        </section>
    );
}

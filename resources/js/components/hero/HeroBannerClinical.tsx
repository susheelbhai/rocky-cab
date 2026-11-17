import { Container } from '@/components/ui/layout/container';

interface HeroBannerClinicalProps {
    label?: string;
    title?: string;
    titleHighlight?: string;
    subtitle?: string;
}

export default function HeroBannerClinical({ label = 'Blog', title = 'Knowledge &', titleHighlight = 'Insights', subtitle }: HeroBannerClinicalProps) {
    return (
        <section className="border-b border-border bg-card py-16 md:py-24">
            <Container className="px-6 md:px-4">
                <div className="grid items-end gap-8 md:grid-cols-2">
                    <div>
                        <div className="mb-4 flex items-center gap-3">
                            <div className="h-1 w-10 rounded-full bg-primary" />
                            <span className="text-xs font-bold uppercase tracking-widest text-primary">{label}</span>
                        </div>
                        <h1 className="text-4xl font-black leading-tight tracking-tight md:text-5xl lg:text-6xl">
                            {title}
                            <span className="text-primary"> {titleHighlight}</span>
                        </h1>
                    </div>
                    <div>
                        <p className="max-w-md text-base leading-relaxed text-muted-foreground md:text-lg">
                            {subtitle ?? 'Read our latest articles, insights, and updates.'}
                        </p>
                    </div>
                </div>
            </Container>
        </section>
    );
}

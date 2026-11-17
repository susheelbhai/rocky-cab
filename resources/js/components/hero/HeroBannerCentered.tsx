import { Container } from '@/components/ui/layout/container';

interface HeroBannerCenteredProps {
    label?: string;
    title?: string;
    subtitle?: string;
}

export default function HeroBannerCentered({ label = 'Blog', title = 'Latest Articles', subtitle }: HeroBannerCenteredProps) {
    return (
        <section className="border-b border-border py-16 md:py-24">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">{label}</span>
                    <h1 className="mt-3 text-4xl font-black tracking-tight md:text-6xl">{title}</h1>
                    <p className="mt-4 text-lg text-muted-foreground">{subtitle ?? 'Read our latest articles, insights, and updates.'}</p>
                </div>
            </Container>
        </section>
    );
}

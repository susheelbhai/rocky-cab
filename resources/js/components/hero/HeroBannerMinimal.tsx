import { Container } from '@/components/ui/layout/container';

interface HeroBannerMinimalProps {
    title?: string;
    subtitle?: string;
}

export default function HeroBannerMinimal({ title = 'Blog', subtitle = 'Knowledge, updates, and expert guidance for better communication health.' }: HeroBannerMinimalProps) {
    return (
        <section className="py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <h1 className="text-5xl font-black tracking-tight md:text-7xl">{title}</h1>
                <p className="mt-4 max-w-lg text-lg text-muted-foreground">{subtitle}</p>
            </Container>
        </section>
    );
}

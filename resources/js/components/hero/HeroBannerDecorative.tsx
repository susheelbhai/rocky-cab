import { Container } from '@/components/ui/layout/container';

interface HeroBannerDecorativeProps {
    title?: string;
    subtitle?: string;
}

export default function HeroBannerDecorative({ title = 'Our Blog', subtitle = 'Stay updated with expert tips, research, and stories about communication health.' }: HeroBannerDecorativeProps) {
    return (
        <section className="relative overflow-hidden py-20 md:py-32">
            <div className="absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2">
                <div className="h-96 w-96 rounded-full bg-primary/5 blur-3xl" />
            </div>
            <Container className="relative px-6 md:px-4">
                <div className="mx-auto max-w-2xl text-center">
                    <h1 className="text-4xl font-black tracking-tight md:text-6xl">{title}</h1>
                    <p className="mt-5 text-lg text-muted-foreground">{subtitle}</p>
                </div>
            </Container>
        </section>
    );
}

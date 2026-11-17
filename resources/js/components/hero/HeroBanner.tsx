import { Container } from '@/components/ui/layout/container';

interface HeroBannerProps {
    bannerImage?: string;
    label?: string;
    title?: string;
}

export default function HeroBanner({ bannerImage, label = 'Our Blog', title = 'Insights & Stories' }: HeroBannerProps) {
    return (
        <section className="relative h-[50vh] min-h-[300px] overflow-hidden">
            <div className="absolute inset-0 bg-cover bg-center" style={bannerImage ? { backgroundImage: `url('${bannerImage}')` } : undefined} />
            <div className="absolute inset-0 bg-linear-to-b from-black/60 via-black/40 to-background" />
            <div className="relative z-10 flex h-full items-end px-6 pb-12">
                <Container>
                    <span className="text-xs font-bold uppercase tracking-widest text-primary">{label}</span>
                    <h1 className="mt-2 text-4xl font-black tracking-tight text-white md:text-6xl">{title}</h1>
                </Container>
            </div>
        </section>
    );
}

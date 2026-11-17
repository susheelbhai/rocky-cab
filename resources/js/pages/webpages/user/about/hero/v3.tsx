// About Hero v3 — Founder-Centric with blurred background
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData, type AboutHeroData } from '../types';

interface Props {
    data: AboutPageData;
    hero: AboutHeroData;
}

export default function HeroV3({ data, hero }: Props) {
    return (
        <section className="relative overflow-hidden bg-primary/5">
            <div
                className="absolute inset-0 opacity-10"
                style={{
                    backgroundImage: `url('${data.banner}')`,
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                    filter: 'blur(2px)',
                }}
            />
            <Container className="relative grid min-h-[500px] items-center gap-8 px-6 py-16 md:grid-cols-2 md:px-4 md:py-24">
                <div className="order-2 md:order-1">
                    <span className="inline-block rounded-full bg-primary/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-primary">
                        {hero?.tagline ?? 'About Us'}
                    </span>
                    <h1 className="mt-6 text-4xl font-black leading-[1.1] tracking-tight md:text-5xl lg:text-6xl">
                        {hero?.title ?? 'We Build'}
                        <span className="block text-primary">{hero?.title_highlight ?? 'What Matters'}</span>
                    </h1>
                    <p className="mt-6 max-w-md text-lg leading-relaxed text-muted-foreground">
                        {hero?.subtitle ?? 'Learn about the people and philosophy behind our practice.'}
                    </p>
                </div>

                <div className="order-1 flex justify-center md:order-2 md:justify-end">
                    <div className="relative">
                        <div className="absolute -inset-4 rounded-full bg-primary/10 blur-2xl" />
                        <img
                            src={data.founder_image}
                            alt="Founder"
                            className="relative h-52 w-52 rounded-full object-cover shadow-2xl ring-4 ring-background sm:h-64 sm:w-64 md:h-80 md:w-80"
                        />
                    </div>
                </div>
            </Container>
        </section>
    );
}

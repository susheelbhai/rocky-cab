// About Hero v1 — Full bleed, cinematic, with diagonal clip
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData, type AboutHeroData } from '../types';

interface Props {
    data: AboutPageData;
    hero: AboutHeroData;
}

export default function HeroV1({ data, hero }: Props) {
    return (
        <section className="relative min-h-[60vh] md:min-h-[90vh] flex items-center justify-center">
            <div
                className="absolute inset-0 bg-cover bg-[position:70%_center] md:bg-center"
                style={{ backgroundImage: `url('${data.banner}')` }}
            />

            {/* Text readability overlay */}
            <div className="absolute inset-0 bg-gradient-to-r from-white/80 via-white/50 to-transparent md:from-white/70 md:via-white/30 md:to-transparent" />

            <div className="absolute top-20 left-10 h-32 w-32 rounded-full bg-primary/10 blur-3xl" />
            <div className="absolute bottom-32 right-16 h-48 w-48 rounded-full bg-accent/10 blur-3xl" />

            <div className="relative z-10 text-left px-6 md:px-16 lg:px-24 max-w-4xl mr-auto">
                <div className="inline-block mb-6">
                    <span className="text-[8px] md:text-xs font-bold uppercase tracking-[0.15em] md:tracking-[0.4em] text-primary border border-primary/30 px-4 py-2 rounded-full backdrop-blur-sm bg-background/60 md:bg-transparent">
                        {hero?.tagline ?? 'About Us'}
                    </span>
                </div>
                <h1 className="text-5xl sm:text-6xl md:text-8xl font-black text-foreground leading-[0.9] tracking-tight drop-shadow-sm">
                    {hero?.title ?? 'We Build'}
                    <span className="block text-primary mt-2">{hero?.title_highlight ?? 'What Matters'}</span>
                </h1>
                <p className="mt-6 md:mt-8 text-base md:text-xl text-foreground/80 md:text-muted-foreground max-w-2xl leading-relaxed font-medium md:font-light drop-shadow-sm">
                    {hero?.subtitle ?? 'More than a company — a collective of thinkers, builders, and dreamers shaping digital experiences.'}
                </p>

                <div className="mt-16 hidden md:flex flex-col items-center gap-2">
                    <span className="text-[10px] uppercase tracking-[0.3em] text-muted-foreground">Scroll</span>
                    <div className="w-px h-12 bg-linear-to-b from-muted-foreground/40 to-transparent animate-pulse" />
                </div>
            </div>

            <div className="absolute bottom-0 left-0 right-0 h-24 bg-background" style={{ clipPath: 'polygon(0 100%, 100% 100%, 100% 0, 0 100%)' }} />
            <div className="absolute bottom-0 left-0 right-0 h-24 bg-background" style={{ clipPath: 'polygon(0 40%, 100% 100%, 0 100%)' }} />
        </section>
    );
}

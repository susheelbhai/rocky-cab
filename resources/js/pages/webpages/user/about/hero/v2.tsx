// About Hero v2 — Dark overlay with centered text
import { ChevronDown } from 'lucide-react';
import { type AboutPageData, type AboutHeroData } from '../types';

interface Props {
    data: AboutPageData;
    hero: AboutHeroData;
}

export default function HeroV2({ data, hero }: Props) {
    return (
        <section className="relative h-[70vh] min-h-[400px] w-full overflow-hidden md:h-[80vh]">
            <div
                className="absolute inset-0 bg-cover bg-center bg-fixed"
                style={{ backgroundImage: `url('${data.banner}')` }}
            />
            <div className="absolute inset-0 bg-linear-to-b from-black/60 via-black/50 to-background" />
            <div className="relative z-10 flex h-full flex-col items-center justify-center px-6">
                <div className="text-center">
                    <span className="inline-flex items-center rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-white/90 backdrop-blur-sm">
                        Our Story
                    </span>
                    <h1 className="mt-6 text-4xl font-bold tracking-tight text-white sm:text-5xl md:text-6xl lg:text-7xl">
                        About Us
                    </h1>
                    <p className="mx-auto mt-4 max-w-xl text-base text-white/75 md:text-lg">
                        Discover who we are, the values that drive us, and the vision shaping our future.
                    </p>
                </div>
                <div className="absolute bottom-8 animate-bounce">
                    <ChevronDown className="h-6 w-6 text-white/60" />
                </div>
            </div>
        </section>
    );
}

// About Founder v3 — Full Bleed Split
import { type AboutPageData, type AboutHeroData } from '../types';

interface Props {
    data: AboutPageData;
    hero: AboutHeroData;
}

export default function FounderV3({ data, hero }: Props) {
    return (
        <section className="relative">
            <div className="grid md:grid-cols-2">
                {/* Left — Image Panel */}
                <div className="relative flex min-h-[300px] items-center justify-center bg-linear-to-br from-primary/8 to-accent/8 p-6 md:min-h-[600px] md:p-10">
                    <div className="relative">
                        <div className="absolute -inset-6 rounded-full bg-primary/5 blur-3xl" />
                        <img
                            src={data.founder_image}
                            alt="Founder"
                            className="relative h-48 w-48 rounded-full object-cover shadow-2xl ring-4 ring-card sm:h-56 sm:w-56 md:h-72 md:w-72 lg:h-80 lg:w-80"
                        />
                    </div>
                    {/* Decorative dots */}
                    <div className="absolute bottom-6 left-6 grid grid-cols-5 gap-2 opacity-20 md:bottom-8 md:left-8">
                        {Array.from({ length: 25 }).map((_, i) => (
                            <div key={i} className="h-1.5 w-1.5 rounded-full bg-primary md:h-2 md:w-2" />
                        ))}
                    </div>
                </div>

                {/* Right — Message Panel */}
                <div className="flex items-center p-6 md:p-14 lg:p-20">
                    <div>
                        <span className="inline-block rounded-full bg-primary/10 px-4 py-1.5 text-xs font-bold uppercase tracking-widest text-primary">
                            From the Founder
                        </span>
                        <h2 className="mt-6 text-2xl font-black leading-tight md:text-4xl">
                            A Message of Care
                        </h2>

                        <div className="mt-6 text-5xl leading-none text-primary/20 md:mt-8 md:text-6xl">&ldquo;</div>

                        <div className="prose prose-base max-w-none text-muted-foreground prose-p:mb-4 prose-p:leading-relaxed prose-strong:text-foreground md:prose-lg">
                            <div dangerouslySetInnerHTML={{ __html: data.founder_message }} />
                        </div>

                        <div className="mt-6 border-t border-border pt-5 md:mt-8 md:pt-6">
                            <p className="text-sm font-bold text-foreground">{hero?.founder_name ?? 'The Founder'}</p>
                            <p className="text-sm text-muted-foreground">{hero?.founder_designation ?? 'Leading with Purpose'}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    );
}

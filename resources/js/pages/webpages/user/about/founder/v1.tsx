// About Founder v1 — Cinematic split with decorative borders
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData, type AboutHeroData } from '../types';

interface Props {
    data: AboutPageData;
    hero: AboutHeroData;
}

export default function FounderV1({ data, hero }: Props) {
    return (
        <section className="py-20 md:py-32 relative">
            <div className="absolute inset-0 opacity-[0.015]" style={{ backgroundImage: 'radial-gradient(circle, currentColor 1px, transparent 1px)', backgroundSize: '24px 24px' }} />

            <Container className="relative px-6 md:px-4">
                <div className="grid md:grid-cols-12 gap-8 md:gap-0 items-center max-w-6xl mx-auto">
                    {/* Founder Image */}
                    <div className="md:col-span-5 flex justify-center md:justify-start">
                        <div className="relative">
                            <div className="absolute -inset-4 rounded-div border border-primary/20 rotate-3" />
                            <div className="absolute -inset-8 rounded-div border border-accent/10 -rotate-2" />

                            <div className="relative overflow-hidden rounded-div shadow-2xl">
                                <img
                                    src={data.founder_image}
                                    alt="Founder"
                                    className="h-64 w-64 md:h-96 md:w-80 object-cover"
                                />
                                <div className="absolute inset-0 bg-linear-to-t from-black/20 to-transparent" />
                            </div>

                            <div className="absolute -bottom-4 -right-4 md:-right-8 rounded-div bg-primary px-4 py-2 shadow-lg">
                                <span className="text-[10px] font-bold uppercase tracking-[0.2em] text-primary-foreground">Founder</span>
                            </div>
                        </div>
                    </div>

                    {/* Message */}
                    <div className="md:col-span-7 md:pl-12 lg:pl-20">
                        <div className="relative">
                            <span className="absolute -top-8 -left-4 text-[100px] md:text-[120px] font-serif text-primary/10 leading-none select-none hidden md:block">
                                &ldquo;
                            </span>

                            <div className="relative">
                                <div className="flex items-center gap-3 mb-6">
                                    <div className="h-px w-8 bg-primary" />
                                    <span className="text-[11px] font-bold uppercase tracking-[0.3em] text-primary">From the Desk of Our Founder</span>
                                </div>

                                <div className="prose prose-base max-w-none text-foreground/80 prose-p:mb-5 prose-p:leading-relaxed md:prose-lg italic">
                                    <div dangerouslySetInnerHTML={{ __html: data.founder_message }} />
                                </div>

                                <div className="mt-8 pt-6 border-t border-border">
                                    <div className="h-px w-16 bg-primary mb-3" />
                                    <p className="text-sm font-semibold text-foreground">{hero?.founder_name ?? 'The Founder'}</p>
                                    <p className="text-xs text-muted-foreground mt-1">{hero?.founder_designation ?? 'Leading with Purpose'}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}

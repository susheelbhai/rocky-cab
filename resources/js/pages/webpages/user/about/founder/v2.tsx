// About Founder v2 — Card-based with glow ring
import { Quote } from 'lucide-react';
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData, type AboutHeroData } from '../types';

interface Props {
    data: AboutPageData;
    hero: AboutHeroData;
}

export default function FounderV2({ data, hero }: Props) {
    return (
        <section className="relative overflow-hidden py-20 md:py-28">
            <div className="absolute inset-0 bg-linear-to-br from-primary/3 via-transparent to-accent/3" />

            <Container className="relative px-6 md:px-4">
                <div className="mx-auto max-w-5xl">
                    <div className="mb-12 text-center">
                        <span className="text-sm font-semibold uppercase tracking-wider text-primary">
                            Leadership
                        </span>
                        <h2 className="mt-3 text-3xl font-bold md:text-4xl">
                            A Message from Our Founder
                        </h2>
                    </div>

                    <div className="overflow-hidden rounded-div bg-card shadow-xl ring-1 ring-border">
                        <div className="grid md:grid-cols-5">
                            {/* Founder Image */}
                            <div className="relative flex items-center justify-center bg-linear-to-br from-primary/10 via-accent/5 to-primary/10 p-8 md:col-span-2 md:p-10">
                                <div className="relative">
                                    <div className="absolute -inset-2 rounded-full bg-linear-to-tr from-primary/30 via-accent/30 to-primary/30 blur-md" />
                                    <div className="relative rounded-full bg-card p-1.5 shadow-lg">
                                        <img
                                            src={data.founder_image}
                                            alt="Founder"
                                            className="h-44 w-44 rounded-full object-cover md:h-56 md:w-56"
                                        />
                                    </div>
                                </div>
                            </div>

                            {/* Founder Message */}
                            <div className="relative p-6 md:col-span-3 md:p-10 lg:p-12">
                                <Quote className="absolute right-6 top-6 h-16 w-16 text-primary/5 md:h-20 md:w-20" />

                                <div className="relative">
                                    <div className="mb-4 inline-flex items-center gap-2 rounded-full bg-primary/5 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.18em] text-primary">
                                        <Quote className="h-3 w-3" />
                                        Founder&apos;s Note
                                    </div>

                                    <div className="prose max-w-none text-muted-foreground md:prose-lg prose-p:mb-4 prose-p:leading-relaxed">
                                        <div dangerouslySetInnerHTML={{ __html: data.founder_message }} />
                                    </div>

                                    <div className="mt-6 pt-4 border-t border-border">
                                        <p className="text-sm font-semibold text-foreground">{hero?.founder_name ?? 'The Founder'}</p>
                                        <p className="text-xs text-muted-foreground mt-1">{hero?.founder_designation ?? 'Leading with Purpose'}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}

// About Values v1 — Bento Grid
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData } from '../types';

interface Props {
    data: AboutPageData;
}

export default function ValuesV1({ data }: Props) {
    return (
        <section className="py-20 md:py-32 bg-muted/30 relative">
            <div className="absolute top-0 left-1/2 -translate-x-1/2 w-px h-20 bg-linear-to-b from-transparent via-primary/40 to-transparent" />

            <Container className="px-6 md:px-4">
                <div className="text-center mb-16">
                    <h2 className="text-4xl md:text-6xl font-black tracking-tight">
                        What We
                        <span className="text-primary"> Stand For</span>
                    </h2>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-6 gap-4 md:gap-5 max-w-5xl mx-auto">
                    {/* OBJECTIVE */}
                    <div className="md:col-span-4 group relative rounded-div bg-card p-6 md:p-10 ring-1 ring-border overflow-hidden transition-all duration-500 hover:ring-primary/30 hover:shadow-2xl">
                        <span className="absolute -right-4 -top-4 text-[100px] md:text-[140px] font-black text-primary/[0.04] leading-none select-none transition-all duration-500 group-hover:text-primary/[0.08]">
                            01
                        </span>
                        <div className="relative">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="h-2 w-2 rounded-full bg-primary animate-pulse" />
                                <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-primary">Objective</span>
                            </div>
                            <h3 className="text-2xl md:text-3xl font-bold mb-4">Why We Exist</h3>
                            <div className="prose prose-sm max-w-none text-muted-foreground prose-p:mb-3 prose-ul:mb-3">
                                <div dangerouslySetInnerHTML={{ __html: data.objective }} />
                            </div>
                        </div>
                    </div>

                    {/* MISSION */}
                    <div className="md:col-span-2 md:row-span-2 group relative rounded-div bg-card p-6 md:p-8 ring-1 ring-border overflow-hidden transition-all duration-500 hover:ring-primary/30 hover:shadow-2xl flex flex-col">
                        <span className="absolute -right-2 -bottom-4 text-[80px] md:text-[100px] font-black text-primary/[0.04] leading-none select-none transition-all duration-500 group-hover:text-primary/[0.08]">
                            02
                        </span>
                        <div className="relative flex-1">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="h-2 w-2 rounded-full bg-accent animate-pulse" />
                                <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-accent-foreground">Mission</span>
                            </div>
                            <h3 className="text-xl md:text-2xl font-bold mb-4">What We Do</h3>
                            <div className="prose prose-sm max-w-none text-muted-foreground prose-p:mb-3 prose-ul:mb-3">
                                <div dangerouslySetInnerHTML={{ __html: data.mission }} />
                            </div>
                        </div>
                    </div>

                    {/* VISION */}
                    <div className="md:col-span-4 group relative rounded-div bg-linear-to-br from-primary/5 via-card to-accent/5 p-6 md:p-10 ring-1 ring-border overflow-hidden transition-all duration-500 hover:ring-primary/30 hover:shadow-2xl">
                        <span className="absolute -left-2 -bottom-4 text-[90px] md:text-[120px] font-black text-primary/[0.04] leading-none select-none transition-all duration-500 group-hover:text-primary/[0.08]">
                            03
                        </span>
                        <div className="relative">
                            <div className="flex items-center gap-3 mb-4">
                                <div className="h-2 w-2 rounded-full bg-primary" />
                                <span className="text-[11px] font-bold uppercase tracking-[0.2em] text-primary">Vision</span>
                            </div>
                            <h3 className="text-2xl md:text-3xl font-bold mb-4">Where We&apos;re Going</h3>
                            <div className="prose prose-sm max-w-none text-muted-foreground prose-p:mb-3 prose-ul:mb-3">
                                <div dangerouslySetInnerHTML={{ __html: data.vision }} />
                            </div>
                        </div>
                    </div>
                </div>
            </Container>
        </section>
    );
}

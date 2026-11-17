// About Values v2 — Staggered Cards with icons
import { Target, Flag, Eye } from 'lucide-react';
import { Container } from '@/components/ui/layout/container';
import { type AboutPageData } from '../types';

interface Props {
    data: AboutPageData;
}

export default function ValuesV2({ data }: Props) {
    const values = [
        { num: '01', title: 'Our Objective', content: data.objective, icon: Target, color: 'from-primary/20 to-primary/5', ml: 'md:ml-0' },
        { num: '02', title: 'Our Mission', content: data.mission, icon: Flag, color: 'from-accent/20 to-accent/5', ml: 'md:ml-8' },
        { num: '03', title: 'Our Vision', content: data.vision, icon: Eye, color: 'from-primary/15 to-accent/10', ml: 'md:ml-16' },
    ];

    return (
        <section className="bg-muted/50 py-20 md:py-28">
            <Container className="px-6 md:px-4">
                <div className="mb-14 text-center">
                    <span className="text-sm font-semibold uppercase tracking-wider text-primary">
                        What Drives Us
                    </span>
                    <h2 className="mt-3 text-3xl font-bold md:text-4xl">
                        What We Stand For
                    </h2>
                    <p className="mx-auto mt-4 max-w-2xl text-muted-foreground">
                        Our core principles guide every decision we make and every project we take on.
                    </p>
                </div>

                <div className="mx-auto max-w-4xl space-y-6">
                    {values.map((item, idx) => (
                        <div
                            key={idx}
                            className={`group relative overflow-hidden rounded-div bg-card p-6 shadow-sm ring-1 ring-border transition-all duration-300 hover:-translate-y-1 hover:shadow-lg md:p-8 ${item.ml}`}
                        >
                            <div className={`absolute inset-0 bg-linear-to-r ${item.color} opacity-0 transition-opacity duration-300 group-hover:opacity-100`} />

                            <div className="relative flex items-start gap-4 md:gap-5">
                                <div className="hidden shrink-0 md:block">
                                    <span className="text-5xl font-black text-primary/15 transition-colors group-hover:text-primary/30">
                                        {item.num}
                                    </span>
                                </div>

                                <div className="shrink-0">
                                    <div className="flex h-12 w-12 items-center justify-center rounded-div bg-primary/10 shadow-sm ring-1 ring-primary/20 transition-transform duration-300 group-hover:scale-110">
                                        <item.icon className="h-6 w-6 text-primary" />
                                    </div>
                                </div>

                                <div className="flex-1">
                                    <h3 className="mb-3 text-lg font-bold md:text-xl">
                                        {item.title}
                                    </h3>
                                    <div className="prose prose-sm max-w-none text-muted-foreground prose-p:mb-2 prose-ul:mb-2">
                                        <div dangerouslySetInnerHTML={{ __html: item.content }} />
                                    </div>
                                </div>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}

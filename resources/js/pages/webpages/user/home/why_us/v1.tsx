import { Container } from '@/components/ui/layout/container';
import type { WhyUsCard } from '../types';

export default function WhyChooseUsSection({ data }: { data: WhyUsCard[] }) {
    if (!data || data.length === 0) return null;

    return (
        <section className="bg-background2 py-14 md:py-20">
            <Container>
                <div className="mb-10 text-center">
                    <span className="text-sm font-bold uppercase tracking-widest text-primary">Why Choose Us</span>
                    <h2 className="mt-2 text-2xl font-bold md:text-3xl">What Sets Us Apart</h2>
                </div>

                <div className="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    {data.map((card, i) => (
                        <div key={i} className="rounded-div bg-card p-6 text-center ring-1 ring-border transition hover:shadow-lg">
                            <div className="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-primary/10">
                                <span className="h-7 w-7 text-primary [&>svg]:h-full [&>svg]:w-full" dangerouslySetInnerHTML={{ __html: card.icon }} />
                            </div>
                            <h3 className="mb-2 text-lg font-semibold text-foreground">{card.title}</h3>
                            <p className="text-sm text-muted-foreground">{card.description}</p>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}

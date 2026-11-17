import { Container } from '@/components/ui/layout/container';
import type { StatData } from '../types';

export default function StatsSection({ data }: { data: StatData[] }) {
    if (!data || data.length === 0) return null;

    return (
        <section className="bg-muted/50 py-12 md:py-16">
            <Container className="px-6 md:px-4">
                <div className="flex flex-wrap items-center justify-center gap-8 md:gap-16">
                    {data.map((s, i) => (
                        <div key={i} className="text-center">
                            <p className="text-3xl font-black text-primary md:text-4xl">{s.value}</p>
                            <p className="mt-1 text-xs font-medium uppercase tracking-wider text-muted-foreground">{s.label}</p>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}

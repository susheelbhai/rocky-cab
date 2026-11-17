import { Container } from '@/components/ui/layout/container';
import type { StatData } from '../types';

export default function StatsSection({ data }: { data: StatData[] }) {
    if (!data || data.length === 0) return null;

    return (
        <section className="border-y border-border bg-card py-10 md:py-14">
            <Container className="px-6 md:px-4">
                <div className="grid grid-cols-2 gap-6 md:grid-cols-4 md:gap-8">
                    {data.map((stat, i) => (
                        <div key={i} className="flex items-center gap-4">
                            <div className="flex h-12 w-12 shrink-0 items-center justify-center rounded-div bg-primary/10">
                                <span className="h-5 w-5 text-primary [&>svg]:h-full [&>svg]:w-full" dangerouslySetInnerHTML={{ __html: stat.icon }} />
                            </div>
                            <div>
                                <p className="text-2xl font-bold text-foreground md:text-3xl">{stat.value}</p>
                                <p className="text-xs text-muted-foreground">{stat.label}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </Container>
        </section>
    );
}

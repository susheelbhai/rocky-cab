// Service Layout v5 — Expandable items (single column)
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type ServiceLayoutProps } from '../types';

export default function LayoutV5({ data, paginationType, CardComponent }: ServiceLayoutProps) {
    return (
        <section className="pb-20 md:pb-28">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('services')}>
                    {(items) => (
                        <div className="mx-auto max-w-4xl space-y-6">
                            {items.map((service, idx) => (
                                <CardComponent key={service.id} service={service} index={idx} />
                            ))}
                        </div>
                    )}
                </PaginationWrapper>
            </Container>
        </section>
    );
}

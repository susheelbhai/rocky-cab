// Service Layout v1 — 3-column grid (first item spans 2 cols)
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type ServiceLayoutProps } from '../types';

export default function LayoutV1({ data, paginationType, CardComponent }: ServiceLayoutProps) {
    return (
        <section className="py-16 md:py-24">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('services')}>
                    {(items) => (
                        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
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

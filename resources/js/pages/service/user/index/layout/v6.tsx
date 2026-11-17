// Service Layout v6 — Bento grid (mixed sizes)
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type ServiceLayoutProps } from '../types';

export default function LayoutV6({ data, paginationType, CardComponent }: ServiceLayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('services')}>
                    {(items) => (
                        <div className="grid gap-4 md:grid-cols-3 md:gap-5">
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

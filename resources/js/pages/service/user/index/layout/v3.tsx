// Service Layout v3 — Numbered list (border-separated items)
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type ServiceLayoutProps } from '../types';

export default function LayoutV3({ data, paginationType, CardComponent }: ServiceLayoutProps) {
    return (
        <section className="border-t border-border pb-20">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('services')}>
                    {(items) => (
                        <>
                            {items.map((service, idx) => (
                                <CardComponent key={service.id} service={service} index={idx} />
                            ))}
                        </>
                    )}
                </PaginationWrapper>
            </Container>
        </section>
    );
}

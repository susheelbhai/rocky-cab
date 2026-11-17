// Service Layout v2 — Zigzag rows (alternating image/text)
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type ServiceLayoutProps } from '../types';

export default function LayoutV2({ data, paginationType, CardComponent }: ServiceLayoutProps) {
    return (
        <section className="py-16 md:py-24">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('services')}>
                    {(items) => (
                        <div className="space-y-12 md:space-y-20">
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

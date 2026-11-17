// Cab Routes Layout v1 — search bar, 3-column card grid, empty state
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import RouteSearchForm from '../components/RouteSearchForm';
import RoutesEmptyStateBox from '../components/RoutesEmptyStateBox';
import { type RoutesLayoutProps } from '../types';

export default function LayoutV1({ data, filters, paginationType, emptyState, CardComponent }: RoutesLayoutProps) {
    const isEmpty = (data?.data ?? []).length === 0;

    return (
        <section className="py-12 md:py-16">
            <Container>
                <RouteSearchForm initialTerm={filters?.q ?? ''} />
                {isEmpty ? (
                    <RoutesEmptyStateBox emptyState={emptyState} />
                ) : (
                    <PaginationWrapper data={data} type={paginationType} route={route('cab.routes.index')} filters={filters?.q ? { q: filters.q } : {}}>
                        {(items) => (
                            <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                                {items.map((item) => (
                                    <CardComponent key={item.id} cabRoute={item} />
                                ))}
                            </div>
                        )}
                    </PaginationWrapper>
                )}
            </Container>
        </section>
    );
}

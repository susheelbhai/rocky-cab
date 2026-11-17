// Fleet index layout v1 — category filter + 3-column grid
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import CategoryFilter from '../components/CategoryFilter';
import { type LayoutProps } from '../components/types';

export default function LayoutV1({ data, filters, categories, paginationType, CardComponent }: LayoutProps) {
    const activeFilters = filters?.category ? { category: filters.category } : undefined;

    return (
        <section className="py-12 md:py-16">
            <Container>
                <CategoryFilter categories={categories} active={filters?.category ?? null} />
                {data.data.length === 0 ? (
                    <div className="rounded-div border border-border bg-card p-8 text-center text-muted-foreground">No vehicles found.</div>
                ) : (
                    <PaginationWrapper data={data} type={paginationType} route={route('cab.fleet.index')} filters={activeFilters}>
                        {(items) => (
                            <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                {items.map((item) => (
                                    <CardComponent key={item.id} item={item} />
                                ))}
                            </div>
                        )}
                    </PaginationWrapper>
                )}
            </Container>
        </section>
    );
}

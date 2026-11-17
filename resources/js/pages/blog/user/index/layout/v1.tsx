// Blog Layout v1 — Featured card + 3-column grid
import { usePage } from '@inertiajs/react';
import PaginationWrapper from '@/components/pagination';
import FeaturedCard from '@/components/cards/FeaturedCard';
import { Container } from '@/components/ui/layout/container';
import { type LayoutProps, type BlogIndexPageProps } from '../types';

export default function LayoutV1({ data, paginationType, CardComponent }: LayoutProps) {
    const { data: pageData } = usePage().props as unknown as BlogIndexPageProps;
    const blogs = pageData?.data || [];
    const featured = blogs[0];

    return (
        <section className="py-14 md:py-20">
            <Container className="px-6 md:px-4">
                {featured && <FeaturedCard item={featured} href={route('blog.show', featured.slug)} />}

                <PaginationWrapper data={data} type={paginationType} route={route('blog.index')}>
                    {(items) => (
                        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            {items.slice(1).map((blog, idx) => (
                                <CardComponent key={blog.id} item={blog} href={route('blog.show', blog.slug)} index={idx} />
                            ))}
                        </div>
                    )}
                </PaginationWrapper>
            </Container>
        </section>
    );
}

// Blog Layout v3 — Masonry columns
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type LayoutProps } from '../types';

export default function LayoutV3({ data, paginationType, CardComponent }: LayoutProps) {
    return (
        <section className="border-t border-border pb-20 pt-12 md:pb-28">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('blog.index')}>
                    {(items) => (
                        <div className="columns-1 gap-6 sm:columns-2 lg:columns-3">
                            {items.map((blog, idx) => (
                                <CardComponent key={blog.id} item={blog} href={route('blog.show', blog.slug)} index={idx} />
                            ))}
                        </div>
                    )}
                </PaginationWrapper>
            </Container>
        </section>
    );
}

// Blog Layout v4 — Stacked rows
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type LayoutProps } from '../types';

export default function LayoutV4({ data, paginationType, CardComponent }: LayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('blog.index')}>
                    {(items) => (
                        <div className="space-y-4">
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

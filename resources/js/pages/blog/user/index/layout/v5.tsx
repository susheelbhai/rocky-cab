// Blog Layout v5 — Single-column expanded items
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type LayoutProps } from '../types';

export default function LayoutV5({ data, paginationType, CardComponent }: LayoutProps) {
    return (
        <section className="pb-20 md:pb-28">
            <Container className="px-6 md:px-4">
                <PaginationWrapper data={data} type={paginationType} route={route('blog.index')}>
                    {(items) => (
                        <div className="mx-auto max-w-4xl space-y-6">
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

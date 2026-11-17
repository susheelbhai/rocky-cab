// Service Layout v4 — Row cards with CTA footer
import PaginationWrapper from '@/components/pagination';
import { Container } from '@/components/ui/layout/container';
import { type ServiceLayoutProps } from '../types';

export default function LayoutV4({ data, paginationType, CardComponent }: ServiceLayoutProps) {
    return (
        <>
            <section className="py-12 md:py-20">
                <Container className="px-6 md:px-4">
                    <PaginationWrapper data={data} type={paginationType} route={route('services')}>
                        {(items) => (
                            <div className="space-y-4">
                                {items.map((service, idx) => (
                                    <CardComponent key={service.id} service={service} index={idx} />
                                ))}
                            </div>
                        )}
                    </PaginationWrapper>
                </Container>
            </section>

            <section className="border-t border-border bg-primary/5 py-12 md:py-16">
                <Container className="px-6 md:px-4">
                    <div className="flex flex-col items-center justify-between gap-6 md:flex-row">
                        <div>
                            <h3 className="text-2xl font-bold md:text-3xl">Need help deciding?</h3>
                            <p className="mt-1 text-muted-foreground">Book a free consultation to discuss your needs.</p>
                        </div>
                        <a href="#appointment" className="cursor-pointer">
                            <button className="cursor-pointer rounded-button bg-primary px-8 py-3.5 text-sm font-bold uppercase tracking-wider text-primary-foreground transition-all hover:bg-primary/90 hover:shadow-lg">
                                Book Appointment
                            </button>
                        </a>
                    </div>
                </Container>
            </section>
        </>
    );
}

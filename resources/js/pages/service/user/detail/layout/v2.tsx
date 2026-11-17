// Service Detail Layout v2 — Full-width centered content (no sidebar)
import { Container } from '@/components/ui/layout/container';
import { type ServiceDetailLayoutProps } from '../types';

export default function LayoutV2({ service, ContentComponent }: ServiceDetailLayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className="mx-auto max-w-3xl">
                    <ContentComponent service={service} />
                </div>
            </Container>
        </section>
    );
}

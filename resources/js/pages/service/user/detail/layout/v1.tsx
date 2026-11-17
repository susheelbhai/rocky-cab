// Service Detail Layout v1 — Content + Sidebar right (2/3 + 1/3 grid)
import { Container } from '@/components/ui/layout/container';
import { type ServiceDetailLayoutProps } from '../types';

export default function LayoutV1({ service, ContentComponent, SidebarComponent, showSidebar }: ServiceDetailLayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className={showSidebar ? 'grid gap-10 md:grid-cols-3' : ''}>
                    <div className={showSidebar ? 'md:col-span-2' : ''}>
                        <ContentComponent service={service} />
                    </div>
                    {showSidebar && <SidebarComponent service={service} />}
                </div>
            </Container>
        </section>
    );
}

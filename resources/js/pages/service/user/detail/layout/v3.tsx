// Service Detail Layout v3 — Sidebar left (1/3 + 2/3 grid)
import { Container } from '@/components/ui/layout/container';
import { type ServiceDetailLayoutProps } from '../types';

export default function LayoutV3({ service, ContentComponent, SidebarComponent, showSidebar }: ServiceDetailLayoutProps) {
    return (
        <section className="py-12 md:py-20">
            <Container className="px-6 md:px-4">
                <div className={showSidebar ? 'grid gap-10 md:grid-cols-3' : ''}>
                    {showSidebar && <SidebarComponent service={service} />}
                    <div className={showSidebar ? 'md:col-span-2' : ''}>
                        <ContentComponent service={service} />
                    </div>
                </div>
            </Container>
        </section>
    );
}

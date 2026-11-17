export type { ServiceDetailData } from './components/types';
import { type ServiceDetailData } from './components/types';

export interface ServiceDetailPageProps {
    data: ServiceDetailData;
    serviceDetailSections: Record<string, string>;
}

export interface ServiceDetailLayoutProps {
    service: ServiceDetailData;
    ContentComponent: React.ComponentType<{ service: ServiceDetailData }>;
    SidebarComponent: React.ComponentType<{ service: ServiceDetailData }>;
    showSidebar: boolean;
}

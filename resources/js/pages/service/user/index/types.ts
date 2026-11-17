import { type Paginator } from '@/components/pagination/types';

export type { ServiceData } from './components/types';
import { type ServiceData } from './components/types';

export interface ServiceIndexPageProps {
    data: Paginator<ServiceData>;
    bannerImage?: string;
    subtitle?: string;
    paginationType?: 'classic' | 'infinite' | 'load_more';
    serviceSections: Record<string, string>;
}

export interface ServiceCardProps {
    service: ServiceData;
    index: number;
}

export type ServiceCardComponent = React.ComponentType<ServiceCardProps>;

export interface ServiceLayoutProps {
    data: Paginator<ServiceData>;
    paginationType: 'classic' | 'infinite' | 'load_more';
    CardComponent: ServiceCardComponent;
}

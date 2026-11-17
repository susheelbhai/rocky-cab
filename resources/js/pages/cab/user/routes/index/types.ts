import { type Paginator } from '@/components/pagination/types';

export type RouteCardData = {
    id: number;
    slug: string;
    title: string;
    pickup_city: string | null;
    drop_city: string | null;
    distance_label: string;
    duration_label: string;
    starting_fare_formatted: string;
    is_featured: boolean;
    url: string;
};

export type RoutesEmptyState = {
    message: string;
    cta_label: string;
    cta_url: string;
};

export type PaginationType = 'classic' | 'infinite' | 'load_more';

export type RoutesIndexPageProps = {
    data: Paginator<RouteCardData>;
    filters: { q: string };
    paginationType?: PaginationType;
    sections?: Record<string, string>;
    emptyState: RoutesEmptyState;
};

export type RouteCardProps = {
    cabRoute: RouteCardData;
};

export type RoutesLayoutProps = {
    data: Paginator<RouteCardData>;
    filters: { q: string };
    paginationType: PaginationType;
    emptyState: RoutesEmptyState;
    CardComponent: React.ComponentType<RouteCardProps>;
};

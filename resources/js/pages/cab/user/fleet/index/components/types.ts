import type { ComponentType } from 'react';
import type { Paginator } from '@/components/pagination/types';

export type PaginationType = 'classic' | 'infinite' | 'load_more';

export type VehicleCardData = {
    id: number;
    slug: string;
    name: string;
    category: string;
    category_label: string;
    seats: number;
    has_ac: boolean;
    rate_per_km_formatted: string;
    display_img: string;
    url: string;
};

export type CategoryOption = {
    label: string;
    value: string;
};

export type FleetFilters = {
    category: string | null;
};

export type FleetIndexPageProps = {
    data: Paginator<VehicleCardData>;
    filters: FleetFilters;
    categories: CategoryOption[];
    paginationType?: PaginationType;
    sections?: Record<string, string>;
};

export type CardComponentProps = {
    item: VehicleCardData;
};

export type CardComponent = ComponentType<CardComponentProps>;

export type LayoutProps = {
    data: Paginator<VehicleCardData>;
    filters: FleetFilters;
    categories: CategoryOption[];
    paginationType: PaginationType;
    CardComponent: CardComponent;
};

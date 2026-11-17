import type { InputDivProps } from '@/components/form/container/input-types';
import type { InputSelectSourceConfig } from '@/components/input-select-source/types';

export type InputDivData = NonNullable<InputDivProps['inputDivData']>;

export type RouteRow = {
    id: number;
    title: string;
    slug: string;
    distance_label: string;
    duration_label: string;
    starting_fare_formatted: string;
    sort_order: number;
    is_featured: number;
    is_active: number;
    created_date: string;
};

export type RouteDetail = {
    id: number;
    title: string;
    slug: string;
    distance_label: string;
    duration_label: string;
    starting_fare_formatted: string;
    description: string;
    travel_tips: string | null;
    sort_order: number;
    is_featured: number;
    is_active: number;
    created_date_time: string;
    fares: { vehicle: string | null; amount_formatted: string }[];
};

export type RouteForm = {
    pickup_city_id: string;
    drop_city_id: string;
    slug: string;
    distance_km: number | string;
    duration_minutes: number | string;
    starting_fare: number | string;
    description: string;
    travel_tips: string;
    sort_order: number;
    is_featured: number;
    is_active: number;
};

export type RouteEditData = {
    id: number;
    pickup_city_id: number | string | null;
    drop_city_id: number | string | null;
    slug: string;
    distance_km: number | string | null;
    duration_minutes: number | string | null;
    starting_fare: number | string | null;
    description: string | null;
    travel_tips: string;
    sort_order: number;
    is_featured: number;
    is_active: number;
};

export type FareRow = {
    vehicle_id: number;
    vehicle_name: string;
    amount: number | null;
};

export type CitySources = {
    pickupCitySource: InputSelectSourceConfig;
    dropCitySource: InputSelectSourceConfig;
};

export type Paginated<T> = {
    data: T[];
    [key: string]: unknown;
};

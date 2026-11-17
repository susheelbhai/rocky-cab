import type { InputDivProps } from '@/components/form/container/input-types';

export type InputDivData = NonNullable<InputDivProps['inputDivData']>;

export type CityRow = {
    id: number;
    name: string;
    slug: string;
    sort_order: number;
    is_active: number;
    created_date: string;
};

export type CityDetail = {
    id: number;
    name: string;
    slug: string;
    sort_order: number;
    is_active: number;
    created_date_time: string;
};

export type CityForm = {
    name: string;
    slug: string;
    sort_order: number;
    is_active: number;
};

export type Paginated<T> = {
    data: T[];
    [key: string]: unknown;
};

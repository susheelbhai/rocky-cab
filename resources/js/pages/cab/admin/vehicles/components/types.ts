import type { InputDivProps } from '@/components/form/container/input-types';

export type InputDivData = NonNullable<InputDivProps['inputDivData']>;

export type SelectOption = { label: string; value: string };

export type VehicleRow = {
    id: number;
    name: string;
    category_label: string;
    seats: number;
    rate_per_km_formatted: string;
    display_img: string;
    sort_order: number;
    is_featured: number;
    is_active: number;
    created_date: string;
};

export type VehicleDetail = {
    id: number;
    name: string;
    slug: string;
    category_label: string;
    seats: number;
    luggage_capacity: number;
    has_ac: number;
    rate_per_km_formatted: string;
    features: string[];
    inclusions: string[];
    exclusions: string[];
    description: string | null;
    display_img: string;
    gallery_images: string[];
    sort_order: number;
    is_featured: number;
    is_active: number;
    created_date_time: string;
};

export type VehicleForm = {
    name: string;
    slug: string;
    category: string;
    seats: number | string;
    luggage_capacity: number | string;
    has_ac: number;
    rate_per_km: number | string;
    features: string[];
    inclusions: string[];
    exclusions: string[];
    description: string;
    image: string | File;
    gallery: (string | File)[];
    is_featured: number;
    sort_order: number;
    is_active: number;
};

export type VehicleEditData = Omit<VehicleForm, 'gallery' | 'image'> & {
    id: number;
    image: string | null;
    gallery_images: string[] | null;
};

export type Paginated<T> = {
    data: T[];
    [key: string]: unknown;
};

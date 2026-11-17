import type { InputDivProps } from '@/components/form/container/input-types';

export type InputDivData = NonNullable<InputDivProps['inputDivData']>;

export type SelectOption = { label: string; value: string };

export type EnquiryRow = {
    id: number;
    name: string;
    phone: string;
    pickup_city: string | null;
    drop_city: string | null;
    trip_type_label: string;
    travel_date: string;
    travel_time: string | null;
    status: string;
    status_label: string;
    created_date_time: string;
};

export type EnquiryDetail = EnquiryRow & {
    route: string | null;
    vehicle: string | null;
    message: string | null;
};

export type EnquiryFilters = {
    status: string | null;
};

export type StatusForm = {
    status: string;
};

export type Paginated<T> = {
    data: T[];
    [key: string]: unknown;
};

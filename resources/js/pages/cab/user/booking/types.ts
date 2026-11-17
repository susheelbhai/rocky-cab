import type { InputSelectSourceConfig } from '@/components/input-select-source/types';

export type BookingOption = {
    label: string;
    value: string;
};

export type BookingDefaults = {
    cab_route_id?: number | string | null;
    pickup_city_id?: number | string | null;
    drop_city_id?: number | string | null;
    vehicle_id?: number | string | null;
    trip_type?: string | null;
};

export type BookingPayload = {
    defaults: BookingDefaults;
    pickupSource: InputSelectSourceConfig;
    dropSource: InputSelectSourceConfig;
    vehicleSource: InputSelectSourceConfig;
    tripTypeOptions: BookingOption[];
};

export type BookingFormType = {
    name: string;
    phone: string;
    pickup_city_id: string;
    drop_city_id: string;
    travel_date: string;
    travel_time: string;
    trip_type: string;
    vehicle_id: string;
    cab_route_id: string;
};

import type { ComponentType } from 'react';
import type { BookingPayload } from '../../../booking/types';

export type SpecItem = {
    label: string;
    value: string;
};

export type VehicleDetail = {
    id: number;
    slug: string;
    name: string;
    category_label: string;
    display_img: string;
    description: string | null;
    gallery: string[];
    specs: SpecItem[];
    features: string[];
    inclusions: string[];
    exclusions: string[];
};

export type FleetDetailPageProps = {
    data: VehicleDetail;
    booking: BookingPayload;
    whatsappMessage?: string;
    sections?: Record<string, string>;
};

export type GalleryComponentProps = {
    name: string;
    images: string[];
};

export type BookingComponentProps = {
    booking: BookingPayload;
};

export type LayoutProps = {
    data: VehicleDetail;
    booking: BookingPayload;
    GalleryComponent: ComponentType<GalleryComponentProps>;
    BookingComponent: ComponentType<BookingComponentProps>;
};

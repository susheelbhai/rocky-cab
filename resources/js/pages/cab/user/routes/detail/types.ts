import { type BookingPayload } from '../../booking/types';
import { type RouteCardData } from '../index/types';

export type RouteDetailData = RouteCardData & {
    description: string | null;
    travel_tips: string | null;
};

export type FareRow = {
    vehicle: string;
    vehicle_slug: string;
    category: string;
    amount_formatted: string;
    disclaimer: string;
};

export type RouteShowPageProps = {
    data: RouteDetailData;
    fareRows: FareRow[];
    relatedRoutes: RouteCardData[];
    booking: BookingPayload;
    whatsappMessage: string;
    sections?: Record<string, string>;
};

export type RouteDetailLayoutProps = {
    data: RouteDetailData;
    relatedRoutes: RouteCardData[];
};

export type RouteDetailFaresProps = {
    fareRows: FareRow[];
};

export type RouteDetailBookingProps = {
    booking: BookingPayload;
};

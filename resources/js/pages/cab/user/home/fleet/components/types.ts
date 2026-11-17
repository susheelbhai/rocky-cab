export type FleetVehicle = {
    id: number;
    slug: string;
    name: string;
    category: string | null;
    seats: number | null;
    display_img: string;
    rate_per_km_formatted: string | null;
};

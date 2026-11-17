import { Car, ClipboardList, MapPin, Route } from "lucide-react";
export const main = [
    {
        title: "Cab",
        icon: Car,
        subfeature: "features.cab",
        children: [
            {
                title: "Booking Enquiries",
                routeName: "admin.cab.enquiries.index",
                icon: ClipboardList,
            },
            {
                title: "Routes",
                routeName: "admin.cab.routes.index",
                icon: Route,
            },
            {
                title: "Cities",
                routeName: "admin.cab.cities.index",
                icon: MapPin,
            },
            {
                title: "Vehicles",
                routeName: "admin.cab.vehicles.index",
                icon: Car,
            },
        ],
    },
];

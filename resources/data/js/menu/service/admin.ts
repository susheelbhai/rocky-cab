import { FileSignature, Server } from "lucide-react";

export const main = [
    {
        title: "Services",
        icon: Server,
        children: [
            {
                title: "All Services",
                routeName: "admin.service.index",
                icon: Server,
            },
            {
                title: "Create Services",
                routeName: "admin.service.create",
                icon: FileSignature,
            },
        ],
    },
];

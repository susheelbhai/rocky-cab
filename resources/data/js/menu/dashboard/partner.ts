import { LayoutGrid, LogOut, Settings } from "lucide-react";

export const main = [
    { title: "Dashboard", routeName: "partner.dashboard", icon: LayoutGrid },
];

export const profile = [
    { title: "Settings", routeName: "partner.profile.edit", icon: Settings },
    { title: "Log Out", routeName: "partner.logout", icon: LogOut },
];

import { LayoutGrid, LogOut, Settings } from "lucide-react";

export const main = [
    { title: "Dashboard", routeName: "admin.dashboard", icon: LayoutGrid },
];

export const footer = [
    { title: "Settings", routeName: "admin.settings.general", icon: Settings },
];

export const profile = [
    { title: "Settings", routeName: "admin.profile.edit", icon: Settings },
    { title: "Log Out", routeName: "admin.logout", icon: LogOut },
];

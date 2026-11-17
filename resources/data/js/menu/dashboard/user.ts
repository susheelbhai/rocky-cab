import { LayoutGrid, LogOut, ShieldCheck, User } from "lucide-react";

export const main = [
    { title: "Dashboard", routeName: "dashboard", icon: LayoutGrid },
];

export const profile = [
    { title: "Dashboard", routeName: "dashboard", icon: LayoutGrid },
    { title: "Profile", routeName: "profile.show", icon: User },
    { title: "Two-Factor Auth", routeName: "two-factor.show", icon: ShieldCheck, subfeature: "auth.two_factor.user" },
    { title: "Log Out", routeName: "logout", icon: LogOut, method: "post" },
];

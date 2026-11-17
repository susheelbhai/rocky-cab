/**
 * Guest application shell — default header navigation layout.
 * Thin wrapper around AppLayout with mode="header".
 */
import type { ComponentType, PropsWithChildren } from "react";
import type { BreadcrumbItem } from "@/types";
import AppLayout from "./app-layout";

interface MenuItem {
    name: string;
    routeName: string;
    icon?: ComponentType;
}

interface ProfileItem {
    name: string;
    routeName: string;
    icon?: ComponentType;
}

export default function AppHeaderLayout({
    children,
    menuItems,
    profileItems,
    loginRoute,
}: PropsWithChildren<{
    breadcrumbs?: BreadcrumbItem[];
    authUser?: { name: string; email: string };
    footerNavItems?: MenuItem[];
    mainNavItems?: MenuItem[];
    profileNavItems?: ProfileItem[];
    menuItems: MenuItem[];
    profileItems: ProfileItem[];
    loginRoute: string;
}>) {
    return (
        <AppLayout mode="header" menuItems={menuItems} profileItems={profileItems} loginRoute={loginRoute}>
            {children}
        </AppLayout>
    );
}

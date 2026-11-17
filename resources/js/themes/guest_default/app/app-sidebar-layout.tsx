/**
 * Guest application shell — sidebar layout variant.
 * Thin wrapper around AppLayout with mode="header".
 */
import type { PropsWithChildren } from "react";
import type { BreadcrumbItem } from "@/types";
import AppLayout from "./app-layout";

interface MenuItem {
    name: string;
    routeName: string;
}

interface ProfileItem {
    name: string;
    routeName: string;
    method?: string;
}

export default function AppSidebarLayout({
    children,
    menuItems,
    profileItems,
    loginRoute,
}: PropsWithChildren<{
    breadcrumbs?: BreadcrumbItem[];
    authUser?: Record<string, unknown>;
    footerNavItems?: Record<string, unknown>[];
    mainNavItems?: Record<string, unknown>[];
    profileNavItems?: Record<string, unknown>[];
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

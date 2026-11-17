import { Head, usePage } from "@inertiajs/react";
import { type ReactNode } from "react";
import { filterMenuBySubfeature } from "@/lib/filter_menu";
import { type BreadcrumbItem, type SharedData } from "@/types";
import { guestMenuItems as menuItems, guestProfileItems as profileItems, loginRoute } from "../../../data/js/user";
import AppLayoutTemplate from "../../themes/guest_default/app/app-header-layout";

interface AppLayoutProps {
    children: ReactNode;
    breadcrumbs?: BreadcrumbItem[];
    title: string;
    description?: string;
    canonicalUrl?: string;
}

export default ({ children, breadcrumbs, ...props }: AppLayoutProps) => {
    const page = usePage<SharedData>();
    const { user } = page.props as unknown as { user?: { name: string; email: string } };
    const appData = (page.props as unknown as { appData?: { name?: string } }).appData;
    const appName = appData?.name ?? page.props.name ?? "App";
    const seo = page.props.seo;
    const fullTitle = `${seo?.title} - ${appName}`;
    const description = seo?.description;
    const canonicalUrl = seo?.canonicalUrl;
    
    return (
        <AppLayoutTemplate
            authUser={user}
            menuItems={filterMenuBySubfeature(menuItems as any, page.props.subfeatures) as any}
            profileItems={profileItems as any}
            loginRoute={loginRoute}
            breadcrumbs={breadcrumbs}
            {...props}
        >
            <Head title={fullTitle} />
            <Head>

                <meta head-key="og:title" property="og:title" content={fullTitle} />
                <meta head-key="twitter:title" name="twitter:title" content={fullTitle} />
            </Head>
            {canonicalUrl && (
                <Head>
                    <link head-key="canonical" rel="canonical" href={canonicalUrl} />
                    <meta head-key="og:url" property="og:url" content={canonicalUrl} />
                </Head>
            )}

            {description && (
                <Head>
                    <meta head-key="description" name="description" content={description} />
                    <meta head-key="og:description" property="og:description" content={description} />
                    <meta head-key="twitter:description" name="twitter:description" content={description} />
                </Head>
            )}
            {children}
        </AppLayoutTemplate>
    );
};

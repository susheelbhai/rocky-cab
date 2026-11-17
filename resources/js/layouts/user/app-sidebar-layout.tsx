import { Head, usePage } from '@inertiajs/react';
import { type ReactNode } from 'react';
import { filterMenuBySubfeature } from '@/lib/filter_menu';
import { type BreadcrumbItem, type SharedData } from '@/types';
import AppLayoutTemplate from '../../themes/user_default/app/app-sidebar-layout';
import { filteredFooterNavItems, filteredMainNavItems, filteredProfileNavItems } from './side-menu';

interface AppLayoutProps {
    children: ReactNode;
    breadcrumbs?: BreadcrumbItem[];
    title?: string;
}

export default ({ children, breadcrumbs, ...props }: AppLayoutProps) => {
    const page = usePage<SharedData>();
    const subfeatures = page.props.subfeatures;
    const auth = (page.props as unknown as {
        auth?: {
            user?: unknown;
            dashboard_url?: string;
            unread_notifications_count?: number;
            unread_notifications?: Array<{ id: string; href?: string }>;
        };
    }).auth;

    const fromController = Array.isArray(page.props.breadcrumbs)
        ? (page.props.breadcrumbs as BreadcrumbItem[])
        : [];
    const trail = fromController.length > 0 ? fromController : (breadcrumbs ?? []);
    const crumbs: BreadcrumbItem[] = [{ title: 'Dashboard', href: route('dashboard') }, ...trail];

    const unreadNotificationsCount = auth?.unread_notifications_count ?? 0;
    const unreadNotifications = auth?.unread_notifications ?? [];
    unreadNotifications.map((notification) => {
        notification.href = route('notification.show', notification.id);
        return notification;
    });
    const notificationData = {
        unreadNotificationsCount,
        unreadNotifications,
        all_notifications_url: route('notification.index'),
    };

    const appData = (page.props as unknown as { appData?: { name?: string } }).appData;
    const appName = appData?.name ?? page.props.name ?? 'App';
    const seo = page.props.seo;
    const fullTitle = seo?.title ? `${seo.title} - ${appName}` : appName;
    const description = seo?.description;
    const canonicalUrl = seo?.canonicalUrl;

    return (
        <AppLayoutTemplate
            authUser={auth as never}
            mainNavItems={filterMenuBySubfeature(filteredMainNavItems, subfeatures) as never}
            footerNavItems={filterMenuBySubfeature(filteredFooterNavItems, subfeatures) as never}
            profileNavItems={filterMenuBySubfeature(filteredProfileNavItems, subfeatures) as never}
            breadcrumbs={crumbs}
            notificationData={notificationData}
            {...props}
        >
            <Head title={fullTitle} />
            {canonicalUrl && (
                <Head>
                    <link head-key="canonical" rel="canonical" href={canonicalUrl} />
                </Head>
            )}
            {description && (
                <Head>
                    <meta head-key="description" name="description" content={description} />
                </Head>
            )}
            {children}
        </AppLayoutTemplate>
    );
};

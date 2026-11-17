import { usePage } from '@inertiajs/react';
import { type ReactNode } from 'react';
import { filterMenuBySubfeature } from '@/lib/filter_menu';
import { type BreadcrumbItem, type SharedData } from '@/types';
import AppLayoutTemplate from '../../themes/admin_default/app/app-sidebar-layout';
import { filteredFooterNavItems, filteredMainNavItems, filteredProfileNavItems } from './side-menu';

interface AppLayoutProps {
  children: ReactNode;
  breadcrumbs?: BreadcrumbItem[];
  title?: string;
}

export default ({ children, breadcrumbs, ...props }: AppLayoutProps) => {
  const page = usePage<SharedData>();
  const { admin } = page.props;
  const subfeatures = page.props.subfeatures;
  const fromController = Array.isArray(page.props.breadcrumbs)
    ? (page.props.breadcrumbs as BreadcrumbItem[])
    : [];
  const trail = fromController.length > 0 ? fromController : (breadcrumbs ?? []);

  breadcrumbs = [{ title: 'Dashboard', href: route('admin.dashboard') }, ...trail];
  const unreadNotificationsCount = page.props.admin?.unread_notifications_count ?? 0;
  const unreadNotifications = page.props.admin?.unread_notifications ?? [];
  const all_notifications_url = route('admin.notification.index');
  unreadNotifications.map((notification: { id: string; href?: string }) => {
    notification.href = route('admin.notification.show', notification.id);
    return notification;
  });
  const notificationData = {
    unreadNotificationsCount,
    unreadNotifications,
    all_notifications_url,
  };
  return (
    <AppLayoutTemplate
      authUser={admin}
      mainNavItems={filterMenuBySubfeature(filteredMainNavItems, subfeatures)}
      footerNavItems={filterMenuBySubfeature(filteredFooterNavItems, subfeatures)}
      profileNavItems={filterMenuBySubfeature(filteredProfileNavItems, subfeatures)}
      breadcrumbs={breadcrumbs}
      notificationData={notificationData}
      {...props}
    >

      {children}
    </AppLayoutTemplate>
  );
};

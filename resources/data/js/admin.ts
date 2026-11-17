import * as menu_dashboard_admin from './menu/dashboard/admin';
import * as menu_webpages_admin from './menu/webpages/admin';
import * as menu_blog_admin from './menu/blog/admin';
import * as menu_service_admin from './menu/service/admin';
import * as menu_common_admin from './menu/common/admin';
import * as menu_pricing_admin from './menu/pricing/admin';
import * as menu_cab_admin from './menu/cab/admin';

const mainNavItems = [
    ...(menu_dashboard_admin.main ?? []),
    ...(menu_webpages_admin.main ?? []),
    ...(menu_blog_admin.main ?? []),
    ...(menu_service_admin.main ?? []),
    ...(menu_common_admin.main ?? []),
    ...(menu_cab_admin.main ?? []),
    ...(menu_pricing_admin.main ?? []),
];

const footerNavItems = [
    ...(menu_dashboard_admin.footer ?? []),
];

const profileNavItems = [
    ...(menu_dashboard_admin.profile ?? []),
];

export { footerNavItems, mainNavItems, profileNavItems };

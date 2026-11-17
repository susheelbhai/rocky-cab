import * as menu_dashboard_user from './menu/dashboard/user';

// Application (task) menu — rendered in the logged-in user sidebar layout.
// Uses the { title, routeName, icon } shape consumed by filterMenuItems / NavMain.
import * as menu_webpages_user from './menu/webpages/user';
import * as menu_blog_user from './menu/blog/user';
import * as menu_service_user from './menu/service/user';
import * as menu_pricing_user from './menu/pricing/user';
import * as menu_cab_user from './menu/cab/user';
const mainNavItems = [
    ...(menu_dashboard_user.main ?? []),
];

const footerNavItems: Array<{ title: string; routeName?: string; icon?: unknown }> = [];

// Profile dropdown items (sidebar footer). Sidebar shape { title, routeName, icon }.
const profileNavItems = [
    ...(menu_dashboard_user.profile ?? []),
];

// Public/guest menu — rendered in the guest header layout for public pages.
// Uses the { name, routeName } shape consumed by the guest header + routeExists filter.
const guestMenuOrder = ['Home', 'About', 'Routes', 'Fleet', 'Services', 'Fares', 'Pricing', 'Blogs', 'FAQ', 'Contact'];
const guestMenuRank = (name: string): number => {
    const index = guestMenuOrder.indexOf(name);
    return index === -1 ? guestMenuOrder.length : index;
};
const guestMenuItems = [
    ...(menu_webpages_user.main ?? []),
    ...(menu_cab_user.header ?? []),
    ...(menu_blog_user.main ?? []),
    ...(menu_service_user.header ?? []),
    ...(menu_pricing_user.header ?? []),
].sort((a, b) => guestMenuRank(a.name) - guestMenuRank(b.name));
// Guest header profile dropdown (when a user is logged in on a public page).
const guestProfileItems = [
    { name: 'Dashboard', routeName: 'dashboard' },
    { name: 'Logout', routeName: 'logout', method: 'post' },
];

const loginRoute = 'login';

export {
    mainNavItems,
    footerNavItems,
    profileNavItems,
    guestMenuItems,
    guestProfileItems,
    loginRoute,
};

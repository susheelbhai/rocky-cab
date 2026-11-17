import * as menu_dashboard_partner from './menu/dashboard/partner';

const mainNavItems = [
    ...(menu_dashboard_partner.main ?? []),
];

const footerNavItems = [];

const profileNavItems = [
    ...(menu_dashboard_partner.profile ?? []),
];

export { footerNavItems, mainNavItems, profileNavItems };

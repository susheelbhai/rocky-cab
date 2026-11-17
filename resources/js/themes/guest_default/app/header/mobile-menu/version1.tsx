// Mobile Menu v1: Dropdown (full-width panel slides down from header)
import { Link } from "@inertiajs/react";
import CtaButtons from "../cta-buttons";

interface MenuItem {
    name: string;
    routeName: string;
}

interface ProfileItem {
    name: string;
    routeName: string;
    method?: string;
}

export default function MobileMenuVersion1({
    menuItems,
    profileItems,
    loginRoute,
    open,
    onClose,
}: {
    menuItems: MenuItem[];
    profileItems: ProfileItem[];
    loginRoute: string;
    open: boolean;
    onClose: () => void;
}) {
    if (!open) return null;

    return (
        <div className="border-t border-border bg-header px-4 pb-4 shadow">
            <nav className="flex flex-col space-y-1.5 pt-3 text-sm font-medium text-header-foreground">
                {menuItems.map((item: MenuItem) => (
                    <Link
                        key={item.name}
                        href={route(item.routeName)}
                        className="rounded-div px-3 py-2 transition-colors hover:bg-muted hover:text-primary"
                        onClick={onClose}
                    >
                        {item.name}
                    </Link>
                ))}

                {/* Mobile: CTA or Auth */}
                <CtaButtons profileItems={profileItems} loginRoute={loginRoute} isMobile />
            </nav>
        </div>
    );
}

// Banner header: regular (no sticky) — transparent background
import { Link } from "@inertiajs/react";
import { useState } from "react";
import { FaBars, FaTimes } from "react-icons/fa";
import { Container } from "@/components/ui/layout/container";
import CtaButtons from "../cta-buttons";
import HeaderLogo from "../header-logo";
import MobileMenu from "../mobile-menu";

const routeExists = (name: string): boolean => {
    try {
        route(name);
        return true;
    } catch {
        return false;
    }
};

interface MenuItem {
    name: string;
    routeName: string;
}

interface ProfileItem {
    name: string;
    routeName: string;
    method?: string;
}

export default function BannerHeaderRegular({
    menuItems,
    profileItems,
    loginRoute
}: {
    menuItems: MenuItem[];
    profileItems: ProfileItem[];
    loginRoute: string;
}) {
    const [menuOpen, setMenuOpen] = useState(false);

    const availableMenuItems = menuItems.filter((item: MenuItem) => routeExists(item.routeName));

    return (
        <header className="relative z-50 border-b border-transparent bg-transparent text-header-foreground">
            <Container className="mx-auto flex items-center justify-between px-4 py-3.5 md:py-4">
                {/* Logo */}
                <HeaderLogo />

                {/* Desktop Menu — center */}
                <nav className="hidden items-center gap-1 text-sm font-medium text-header-foreground lg:flex">
                    {availableMenuItems.map((item: MenuItem) => (
                        <Link
                            key={item.name}
                            href={route(item.routeName)}
                            className="cursor-pointer px-3 py-2 transition-colors hover:text-primary"
                        >
                            {item.name}
                        </Link>
                    ))}
                </nav>

                {/* Right section: CTA buttons or Auth */}
                <CtaButtons profileItems={profileItems} loginRoute={loginRoute} />

                {/* Mobile Menu Toggle */}
                <button
                    onClick={() => setMenuOpen((prev) => !prev)}
                    className="flex cursor-pointer items-center text-xl text-muted-foreground lg:hidden"
                >
                    {menuOpen ? <FaTimes /> : <FaBars />}
                </button>
            </Container>

            {/* Mobile Menu */}
            <MobileMenu
                menuItems={availableMenuItems}
                profileItems={profileItems}
                loginRoute={loginRoute}
                open={menuOpen}
                onClose={() => setMenuOpen(false)}
            />
        </header>
    );
}

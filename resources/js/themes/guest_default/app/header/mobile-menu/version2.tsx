// Mobile Menu v2: Side drawer (slides in from the left)
import { Link } from "@inertiajs/react";
import { useEffect } from "react";
import { FaTimes } from "react-icons/fa";
import CtaButtons from "../cta-buttons";
import HeaderLogo from "../header-logo";

interface MenuItem {
    name: string;
    routeName: string;
}

interface ProfileItem {
    name: string;
    routeName: string;
    method?: string;
}

export default function MobileMenuVersion2({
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
    // Lock body scroll when drawer is open
    useEffect(() => {
        if (open) {
            document.body.style.overflow = "hidden";
        } else {
            document.body.style.overflow = "";
        }
        return () => {
            document.body.style.overflow = "";
        };
    }, [open]);

    return (
        <>
            {/* Backdrop */}
            <div
                className={`fixed inset-0 z-[998] bg-black/50 transition-opacity duration-300 ${
                    open ? "opacity-100" : "pointer-events-none opacity-0"
                }`}
                onClick={onClose}
            />

            {/* Drawer */}
            <div
                className={`fixed inset-y-0 left-0 z-[999] flex w-72 flex-col bg-header shadow-xl transition-transform duration-300 ease-in-out ${
                    open ? "translate-x-0" : "-translate-x-full"
                }`}
            >
                {/* Drawer Header */}
                <div className="flex items-center justify-between border-b border-border px-4 py-3.5">
                    <HeaderLogo />
                    <button
                        onClick={onClose}
                        className="flex cursor-pointer items-center justify-center rounded-div p-1.5 text-muted-foreground transition-colors hover:bg-muted hover:text-foreground"
                        aria-label="Close menu"
                    >
                        <FaTimes className="h-5 w-5" />
                    </button>
                </div>

                {/* Nav Links */}
                <nav className="flex-1 overflow-y-auto px-3 py-4">
                    <div className="flex flex-col space-y-1">
                        {menuItems.map((item: MenuItem) => (
                            <Link
                                key={item.name}
                                href={route(item.routeName)}
                                className="rounded-div px-3 py-2.5 text-sm font-medium text-header-foreground transition-colors hover:bg-muted hover:text-primary"
                                onClick={onClose}
                            >
                                {item.name}
                            </Link>
                        ))}
                    </div>
                </nav>

                {/* CTA / Auth at bottom */}
                <div className="border-t border-border px-3 py-4">
                    <CtaButtons profileItems={profileItems} loginRoute={loginRoute} isMobile />
                </div>
            </div>
        </>
    );
}

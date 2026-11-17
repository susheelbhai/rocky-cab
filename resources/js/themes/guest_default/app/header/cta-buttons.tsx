// Shared CTA + Auth buttons component for all header variants
// CTA: controlled by ShareDataMiddleware (headerCtaButtons prop)
// Auth: controlled by login route availability
// Both are independent — none, either, or both can show
import { usePage } from "@inertiajs/react";
import type { SharedData } from '@/types';
import AuthSection from "../auth-section";
import GuestNotificationBell from "./guest-notification-bell";

interface CtaButton {
    label: string;
    icon: string;
    svg: string;
    url: string | null;
    visible: boolean;
    style: 'outline' | 'solid';
}

interface ProfileItem {
    name: string;
    routeName: string;
    method?: string;
}

const routeExists = (name: string): boolean => {
    try {
        route(name);
        return true;
    } catch {
        return false;
    }
};

export default function CtaButtons({
    profileItems,
    loginRoute,
    isMobile = false,
}: {
    profileItems: ProfileItem[];
    loginRoute: string;
    isMobile?: boolean;
}) {
    const ctaButtons = ((usePage<SharedData>().props as any).headerCtaButtons || []) as CtaButton[];
    const visibleCtas = ctaButtons.filter(b => b.visible && b.url);
    const loginExists = routeExists(loginRoute);
    const isAuthenticated = !!(usePage().props as any).auth?.user;

    // Nothing to show
    if (visibleCtas.length === 0 && !loginExists && !isAuthenticated) return null;

    if (isMobile) {
        return (
            <div className="flex flex-col gap-2 border-t border-border pt-3">
                {visibleCtas.map((btn) => (
                    <a
                        key={btn.label}
                        href={btn.url!}
                        className={`inline-flex cursor-pointer items-center justify-center gap-2 rounded-button px-4 py-2 text-sm font-medium ${
                            btn.style === 'outline'
                                ? 'border border-primary text-primary'
                                : 'bg-primary text-primary-foreground'
                        }`}
                    >
                        <span dangerouslySetInnerHTML={{ __html: btn.svg }} />
                        {btn.label}
                    </a>
                ))}
                <GuestNotificationBell />
                {loginExists && <AuthSection profileItems={profileItems} loginRoute={loginRoute} isMobile />}
            </div>
        );
    }

    // Desktop
    return (
        <div className="hidden items-center gap-2 md:flex">
            {visibleCtas.map((btn) => (
                <a
                    key={btn.label}
                    href={btn.url!}
                    className={`inline-flex cursor-pointer items-center gap-2 rounded-button px-4 py-2 text-sm font-medium transition-colors ${
                        btn.style === 'outline'
                            ? 'border border-primary bg-white text-primary hover:bg-primary hover:text-primary-foreground'
                            : 'bg-primary text-primary-foreground hover:bg-primary/90'
                    }`}
                >
                    <span dangerouslySetInnerHTML={{ __html: btn.svg }} />
                    {btn.label}
                </a>
            ))}
            <GuestNotificationBell />
            {loginExists && <AuthSection profileItems={profileItems} loginRoute={loginRoute} />}
        </div>
    );
}

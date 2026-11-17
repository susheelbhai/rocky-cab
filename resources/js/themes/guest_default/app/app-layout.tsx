/**
 * Shared guest application layout.
 * Used by app-header-layout and app-banner-layout via the `mode` prop.
 */
import { usePage } from "@inertiajs/react";
import type { ComponentType, PropsWithChildren } from "react";
import { lazy, Suspense, useEffect, useRef, useState } from "react";
import type { FlashType } from "@/components/ui/alert/flash1";
import { FlashMessage } from "@/components/ui/alert/flash1";
import { ScrollToTopButton } from "@/components/ui/navigation/scroll-to-top-button";
import { type SharedData } from "@/types";
import Appointment from "./appointment";
import CtaBar from "./cta-bar";
import Footer from "./footer";
import GoogleMap from "./google-map";
import BannerHeaderRegular from "./header/banner/regular";
import BannerHeaderSticky from "./header/banner/sticky";
import HeaderRegular from "./header/default/regular";
import HeaderSticky from "./header/default/sticky";
import TopHeader from "./top-header";

// Consent stays off the first bundle. Appointment is a normal import so its
// copy is in the first HTML, the same way Digamite serves it to crawlers.
const DpdpConsent = lazy(() => import("./dpdp-consent"));

interface MenuItem {
    name: string;
    routeName: string;
    icon?: ComponentType;
}

interface ProfileItem {
    name: string;
    routeName: string;
    icon?: ComponentType;
}

interface AppLayoutProps {
    mode: 'header' | 'banner';
    menuItems: MenuItem[];
    profileItems: ProfileItem[];
    loginRoute: string;
}

export default function AppLayout({
    mode,
    children,
    menuItems,
    profileItems,
    loginRoute,
}: PropsWithChildren<AppLayoutProps>) {
    const page = usePage<SharedData>();
    const { flash = {} } = page.props as {
        flash?: Partial<Record<FlashType, string>> & { id?: string | null };
    };
    const headerVersion = (page.props as any).headerVersion ?? '';
    const topHeaderVersion = (page.props as any).topHeaderVersion ?? '';
    const appointmentVersion = (page.props as any).appointmentVersion ?? '';
    const dpdpConsentVersion = (page.props as any).dpdpConsentVersion ?? '';
    const footerVersion = (page.props as any).footerVersion ?? '';
    const ctaBarVersion = (page.props as any).ctaBarVersion ?? '';
    const scrollToTop = (page.props as any).scrollToTop ?? '';
    const googleMapEnabled = (page.props as any).googleMapEnabled ?? false;

    const isBanner = mode === 'banner';

    // Resolve header component based on mode + version (null when disabled)
    const Header = headerVersion
        ? (isBanner
            ? (headerVersion === 'regular' ? BannerHeaderRegular : BannerHeaderSticky)
            : (headerVersion === 'regular' ? HeaderRegular : HeaderSticky))
        : null;

    const [visibleFlash, setVisibleFlash] = useState<{
        type: FlashType;
        message: string;
    } | null>(null);

    // Measure heights for CSS variables
    const topHeaderRef = useRef<HTMLDivElement>(null);
    const headerRef = useRef<HTMLDivElement>(null);
    const [totalHeaderHeight, setTotalHeaderHeight] = useState(0);

    useEffect(() => {
        const updateHeight = () => {
            const topH = topHeaderRef.current?.offsetHeight || 0;

            if (isBanner) {
                const headerEl = topHeaderRef.current?.nextElementSibling as HTMLElement | null;
                const headerH = headerEl?.offsetHeight || 0;
                setTotalHeaderHeight(topH + headerH);
                document.documentElement.style.setProperty('--header-height', '0px');
                document.documentElement.style.setProperty('--slide-pt', `${topH + headerH}px`);
            } else {
                const headerH = headerRef.current?.offsetHeight || 0;
                document.documentElement.style.setProperty('--header-height', `${topH + headerH}px`);
            }
        };
        updateHeight();
        window.addEventListener('resize', updateHeight);
        return () => window.removeEventListener('resize', updateHeight);
    }, [isBanner]);

    // Handle flash messages
    useEffect(() => {
        const timer = setTimeout(() => {
            if (flash.success) {
                setVisibleFlash({ type: "success", message: flash.success });
            } else if (flash.warning) {
                setVisibleFlash({ type: "warning", message: flash.warning });
            } else if (flash.error) {
                setVisibleFlash({ type: "error", message: flash.error });
            } else {
                setVisibleFlash(null);
            }
        }, 0);

        if (flash.success || flash.warning || flash.error) {
            const hideTimer = setTimeout(() => setVisibleFlash(null), 5000);
            return () => {
                clearTimeout(timer);
                clearTimeout(hideTimer);
            };
        }

        return () => clearTimeout(timer);
        // Keyed on `flash.id` (unique per response) so identical repeated
        // messages re-trigger the toast without a full page reload.
    }, [flash.id]);

    // Flash message block (shared)
    const flashBlock = visibleFlash && (
        <div className="mx-auto items-center justify-between">
            <FlashMessage
                type={visibleFlash.type}
                message={visibleFlash.message}
                onClose={() => setVisibleFlash(null)}
            />
        </div>
    );

    if (isBanner) {
        return (
            <div className="overflow-x-clip bg-background text-foreground">
                {/* Top header */}
                <div ref={topHeaderRef} className="relative z-40">
                    {topHeaderVersion && <TopHeader />}
                </div>

                {/* Banner header */}
                {Header && (
                    <Header menuItems={menuItems} profileItems={profileItems} loginRoute={loginRoute} />
                )}

                {/* Content pulled up behind header */}
                <div style={{ marginTop: -totalHeaderHeight }}>
                    {flashBlock}
                    {children}
                </div>

                {appointmentVersion && <Appointment />}
                <Suspense fallback={null}>
                    {dpdpConsentVersion && <DpdpConsent />}
                </Suspense>
                {googleMapEnabled && <GoogleMap />}
                {footerVersion && <Footer />}
                {ctaBarVersion && <CtaBar />}
                {scrollToTop && <ScrollToTopButton variant={scrollToTop} />}
            </div>
        );
    }

    return (
        <div className="flex min-h-screen flex-col overflow-x-clip bg-background text-foreground">
            {/* Top header */}
            <div ref={topHeaderRef}>
                {topHeaderVersion && <TopHeader />}
            </div>

            {/* Default header */}
            {Header && (
                <div ref={headerRef} className={headerVersion === 'sticky' ? 'sticky top-0 z-40' : ''}>
                    <Header menuItems={menuItems} profileItems={profileItems} loginRoute={loginRoute} />
                </div>
            )}

            {/* Content */}
            <main className="flex-1">
                {flashBlock}
                {children}
            </main>

            {appointmentVersion && <Appointment />}
            <Suspense fallback={null}>
                {dpdpConsentVersion && <DpdpConsent />}
            </Suspense>
            {googleMapEnabled && <GoogleMap />}
            {footerVersion && <Footer />}
            {ctaBarVersion && <CtaBar />}
            {scrollToTop && <ScrollToTopButton variant={scrollToTop} />}
        </div>
    );
}

import { Link, usePage } from '@inertiajs/react';
import { type PropsWithChildren } from 'react';
import Heading from '@/components/ui/typography/heading';
import { Separator } from '@/components/ui/layout/separator';
import { cn } from '@/lib/utils';
import { type NavItem, type SharedData } from '@/types';

function twoFactorNavFromPath(pathname: string, flags: Record<string, boolean>): NavItem | null {
    const entries: Array<{ prefix: string; role: string; href: string }> = [
        { prefix: '/admin/settings', role: 'admin', href: '/admin/settings/two-factor' },
        { prefix: '/partner/settings', role: 'partner', href: '/partner/settings/two-factor' },
        { prefix: '/dealer/settings', role: 'dealer', href: '/dealer/settings/two-factor' },
        { prefix: '/distributor/settings', role: 'distributor', href: '/distributor/settings/two-factor' },
        { prefix: '/technician/settings', role: 'technician', href: '/technician/settings/two-factor' },
        { prefix: '/settings', role: 'user', href: '/settings/two-factor' },
    ];

    const match = entries.find((entry) => pathname.startsWith(entry.prefix));

    if (!match || !flags[match.role]) {
        return null;
    }

    return {
        title: 'Two-Factor Auth',
        href: match.href,
        icon: null,
    };
}

export default function SettingsLayout({ children, sidebarNavItems}: PropsWithChildren<{sidebarNavItems: NavItem[]}>) {
    const flags = usePage<SharedData>().props.subfeatures?.auth?.two_factor ?? {};

    // When server-side rendering, we only render the layout on the client...
    if (typeof window === 'undefined') {
        return null;
    }

    const currentPath = window.location.pathname;
    const twoFactorItem = twoFactorNavFromPath(currentPath, flags);
    const items = twoFactorItem && !sidebarNavItems.some((item) => item.href === twoFactorItem.href)
        ? [...sidebarNavItems, twoFactorItem]
        : sidebarNavItems;

    return (
        <div className="px-4 py-6">
            <Heading title="Settings" description="Manage your profile and account settings" />

            <div className="flex flex-col space-y-8 lg:flex-row lg:space-y-0 lg:space-x-12">
                <aside className="w-full max-w-xl lg:w-48">
                    <nav className="flex flex-col space-y-1 space-x-0">
                        {items.map((item, index) => (
                            item.href && (
                                <Link
                                    key={`${item.href}-${index}`}
                                    href={item.href}
                                    prefetch
                                    className={cn(
                                        'inline-flex h-8 items-center justify-start gap-2 whitespace-nowrap rounded-div px-3 text-sm font-medium cursor-pointer transition-colors hover:bg-accent hover:text-accent-foreground',
                                        {
                                            'bg-muted': currentPath === item.href,
                                        }
                                    )}
                                >
                                    {item.title}
                                </Link>
                            )
                        ))}
                    </nav>
                </aside>

                <Separator className="my-6 md:hidden" />

                <div className="flex-1 md:max-w-2xl">
                    <section className="max-w-xl space-y-12">{children}</section>
                </div>
            </div>
        </div>
    );
}

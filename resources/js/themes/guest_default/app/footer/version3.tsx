import { Link, usePage } from '@inertiajs/react';
import React from 'react';
import { Container } from '@/components/ui/layout/container';
import { iconMap } from './icon-map';
import type { FooterPageProps, ImportantLink } from './types';

/**
 * Version 3 — Minimal 2-row footer
 * Row 1: Logo left, inline links right.
 * Row 2: Copyright left, social icons right.
 */
const FooterVersion3: React.FC = () => {
    const { appData, important_links, footerData } = usePage<FooterPageProps>().props;

    const socialLinks = (footerData?.socialLinks ?? [])
        .map((s) => ({ url: s.url, label: s.name, Icon: iconMap[s.icon] }))
        .filter((s) => s.Icon);

    return (
        <footer className="bg-footer text-footer-foreground">
            <Container className="py-8">
                {/* Row 1: Logo + Links */}
                <div className="flex flex-col items-center justify-between gap-6 md:flex-row">
                    <Link href="/" className="cursor-pointer">
                        {appData.light_logo && (
                            <img src={appData.light_logo} alt={appData.name || 'Logo'} className="h-8 w-auto" />
                        )}
                    </Link>

                    <nav className="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                        {important_links.map((link: ImportantLink) => (
                            <Link key={link.id} href={link.href} className="cursor-pointer text-muted-foreground transition-colors hover:text-footer-foreground">
                                {link.name}
                            </Link>
                        ))}
                    </nav>
                </div>

                {/* Separator */}
                <div className="my-6 border-t border-border" />

                {/* Row 2: Copyright + Social */}
                <div className="flex flex-col items-center justify-between gap-4 md:flex-row">
                    <div className="text-xs text-muted-foreground">{footerData.copyright} · {footerData.developed_by}{' '}<a href={footerData.developed_by_url} target="_blank" rel="noreferrer" className="cursor-pointer hover:underline hover:text-primary">{footerData.developed_by_name}</a></div>

                    <div className="flex items-center gap-3">
                        {socialLinks.map(({ url, label, Icon }) => (
                            <a key={label} href={url} target="_blank" rel="noreferrer" aria-label={label} className="cursor-pointer text-muted-foreground transition-colors hover:text-primary">
                                <Icon className="h-4 w-4" />
                            </a>
                        ))}
                    </div>
                </div>
            </Container>
        </footer>
    );
};

export default FooterVersion3;

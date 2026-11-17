import { Link, usePage } from '@inertiajs/react';
import React from 'react';
import { Container } from '@/components/ui/layout/container';
import { EmailImageLink } from '@/components/ui/email-image-link';
import { Mail, Phone } from 'lucide-react';
import { iconMap } from './icon-map';
import type { FooterPageProps, ImportantLink } from './types';

/**
 * Version 4 — Centered single-column
 * Everything stacked and centered: logo, tagline, links, contact, social, copyright.
 */
const FooterVersion4: React.FC = () => {
    const { appData, important_links, footerData } = usePage<FooterPageProps>().props;

    const socialLinks = (footerData?.socialLinks ?? [])
        .map((s) => ({ url: s.url, label: s.name, Icon: iconMap[s.icon] }))
        .filter((s) => s.Icon);

    return (
        <footer className="bg-footer text-footer-foreground">
            <div className="h-px w-full bg-border" />

            <Container className="py-12">
                <div className="flex flex-col items-center space-y-8 text-center">
                    {/* Logo */}
                    <Link href="/" className="cursor-pointer">
                        {appData.light_logo && (
                            <img src={appData.light_logo} alt={appData.name || 'Logo'} className="h-12 w-auto" />
                        )}
                    </Link>

                    {/* Tagline */}
                    <p className="max-w-md text-sm leading-relaxed text-muted-foreground">
                        {appData.tagline || 'Committed to delivering quality services with trust and excellence.'}
                    </p>

                    {/* Links */}
                    <nav className="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm">
                        {important_links.map((link: ImportantLink) => (
                            <Link key={link.id} href={link.href} className="cursor-pointer text-muted-foreground transition-colors hover:text-primary">
                                {link.name}
                            </Link>
                        ))}
                    </nav>

                    {/* Contact */}
                    <div className="flex flex-wrap items-center justify-center gap-6 text-sm text-muted-foreground">
                        {appData.phone && (
                            <a href={`tel:${appData.phone}`} className="inline-flex cursor-pointer items-center gap-1.5 transition-colors hover:text-footer-foreground">
                                <Phone className="h-3.5 w-3.5 text-primary" />
                                <span>{appData.phone}</span>
                            </a>
                        )}
                        {appData.phone2 && (
                            <a href={`tel:${appData.phone2}`} className="inline-flex cursor-pointer items-center gap-1.5 transition-colors hover:text-footer-foreground">
                                <Phone className="h-3.5 w-3.5 text-primary" />
                                <span>{appData.phone2}</span>
                            </a>
                        )}
                        <span className="inline-flex items-center gap-1.5">
                            <Mail className="h-3.5 w-3.5 text-primary" />
                            <EmailImageLink
                                variant="plain"
                                color="#ffffff"
                                fontSize={16}
                                fontWeight={400}
                                className="inline-block cursor-pointer font-normal text-muted-foreground transition-colors hover:text-footer-foreground"
                                imgClassName="inline-block h-[16px] w-auto max-w-[280px] align-[-2px]"
                            />
                        </span>
                    </div>

                    {/* Social */}
                    <div className="flex items-center gap-3">
                        {socialLinks.map(({ url, label, Icon }) => (
                            <a key={label} href={url} target="_blank" rel="noreferrer" aria-label={label} className="flex h-10 w-10 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary hover:bg-primary/5 hover:text-primary">
                                <Icon className="h-4 w-4" />
                            </a>
                        ))}
                    </div>

                    {/* Copyright */}
                    <div className="border-t border-border pt-6 text-xs text-muted-foreground">
                        {footerData.copyright} · {footerData.developed_by}{' '}
                        <a href={footerData.developed_by_url} target="_blank" rel="noreferrer" className="cursor-pointer hover:underline hover:text-footer-foreground">
                            {footerData.developed_by_name}
                        </a>
                    </div>
                </div>
            </Container>
        </footer>
    );
};

export default FooterVersion4;

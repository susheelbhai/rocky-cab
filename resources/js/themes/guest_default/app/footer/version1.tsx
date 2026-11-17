import { Link, usePage } from '@inertiajs/react';
import React from 'react';
import { Container } from '@/components/ui/layout/container';
import { EmailImageLink } from '@/components/ui/email-image-link';
import { iconMap } from './icon-map';
import type { FooterPageProps, ImportantLink } from './types';

/**
 * Version 1 — 3-column layout
 * Logo + contact left, important links center, social icons right.
 */
const FooterVersion1: React.FC = () => {
    const { appData, important_links, footerData } = usePage<FooterPageProps>().props;

    const socialLinks = (footerData?.socialLinks ?? [])
        .map((s) => ({ url: s.url, label: s.name, Icon: iconMap[s.icon] }))
        .filter((s) => s.Icon);

    return (
        <footer className="bg-footer text-footer-foreground">
            <div className="h-1 w-full bg-secondary" />

            <Container className="py-10">
                <div className="grid grid-cols-1 gap-10 md:grid-cols-3">
                    {/* Section 1: Logo + Contact */}
                    <div className="space-y-4">
                        <Link href="/" className="cursor-pointer inline-flex items-center gap-3">
                            {appData.light_logo && (
                                <img src={appData.light_logo} alt={appData.name || 'Logo'} className="h-10 w-auto" />
                            )}
                        </Link>

                        <p className="max-w-xs text-sm text-muted-foreground">
                            {appData.tagline || 'Committed to delivering quality services with trust and excellence.'}
                        </p>

                        <div className="mt-4 space-y-1.5 text-sm">
                            <p>
                                <span className="mr-1.5 text-primary">📞</span>
                                <a href={`tel:${appData.phone}`} className="cursor-pointer text-muted-foreground transition-colors hover:text-footer-foreground">
                                    {appData.phone}
                                </a>
                            </p>
                            {appData.phone2 && (
                                <p>
                                    <span className="mr-1.5 text-primary">📞</span>
                                    <a href={`tel:${appData.phone2}`} className="cursor-pointer text-muted-foreground transition-colors hover:text-footer-foreground">
                                        {appData.phone2}
                                    </a>
                                </p>
                            )}
                            <p>
                                <span className="mr-1.5 text-primary">✉️</span>
                                <EmailImageLink
                                    email={appData.email}
                                    variant="plain"
                                    color="#ffffff"
                                    fontSize={18}
                                    fontWeight={400}
                                    className="inline-block cursor-pointer font-normal text-muted-foreground transition-colors hover:text-footer-foreground"
                                    imgClassName="inline-block h-[18px] w-auto max-w-[360px] align-[-2px]"
                                />
                            </p>
                            {(appData.postal_address?.streetAddress || appData.address) && (
                                <p className="flex items-start text-sm">
                                    <span className="mr-1.5 text-primary">🏢</span>
                                    <address className="text-muted-foreground not-italic" itemScope itemType="https://schema.org/PostalAddress">
                                        <span className="sr-only">Address</span>
                                        <span itemProp="streetAddress">{appData.postal_address?.streetAddress || appData.address}</span>
                                        {appData.postal_address?.addressLocality && (
                                            <>, <span itemProp="addressLocality">{appData.postal_address.addressLocality}</span></>
                                        )}
                                        {appData.postal_address?.addressRegion && (
                                            <>, <span itemProp="addressRegion">{appData.postal_address.addressRegion}</span></>
                                        )}
                                        {appData.postal_address?.postalCode && (
                                            <> <span itemProp="postalCode">{appData.postal_address.postalCode}</span></>
                                        )}
                                    </address>
                                </p>
                            )}
                        </div>
                    </div>

                    {/* Section 2: Important Links */}
                    <div>
                        <h2 className="mb-4 text-base font-semibold tracking-wide text-footer-foreground">Important Links</h2>
                        <ul className="space-y-2 text-sm">
                            {important_links.map((link: ImportantLink) => (
                                <li key={link.id}>
                                    <Link href={link.href} className="inline-flex cursor-pointer items-center gap-2 text-muted-foreground transition-colors hover:text-footer-foreground">
                                        {link.name}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>

                    {/* Section 3: Social */}
                    <div className="space-y-4">
                        <h2 className="mb-2 text-base font-semibold tracking-wide text-footer-foreground">Connect With Us</h2>
                        <div className="flex flex-wrap items-center gap-3">
                            {socialLinks.map(({ url, label, Icon }) => (
                                <a key={label} href={url} target="_blank" rel="noreferrer" aria-label={label} className="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-primary text-primary-foreground transition-all hover:-translate-y-0.5 hover:bg-secondary">
                                    <Icon />
                                </a>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Bottom bar */}
                <div className="mt-8 border-t border-border py-4 text-center text-xs text-muted-foreground">
                    {footerData.copyright} · {footerData.developed_by}{' '}
                    <a href={footerData.developed_by_url} target="_blank" rel="noreferrer" className="cursor-pointer hover:underline hover:text-footer-foreground">
                        {footerData.developed_by_name}
                    </a>
                </div>
            </Container>
        </footer>
    );
};

export default FooterVersion1;

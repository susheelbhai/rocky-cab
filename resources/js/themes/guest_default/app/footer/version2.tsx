import { Link, usePage } from '@inertiajs/react';
import React from 'react';
import { Container } from '@/components/ui/layout/container';
import { EmailImageLink } from '@/components/ui/email-image-link';
import { Mail, MapPin, Phone } from 'lucide-react';
import { iconMap } from './icon-map';
import type { FooterPageProps, ImportantLink } from './types';

/**
 * Version 2 — 4-column layout
 * Col 1: Logo + tagline. Col 2: Quick links. Col 3: Contact info. Col 4: Social icons.
 */
const FooterVersion2: React.FC = () => {
    const { appData, important_links, footerData } = usePage<FooterPageProps>().props;

    const socialLinks = (footerData?.socialLinks ?? [])
        .map((s) => ({ url: s.url, label: s.name, Icon: iconMap[s.icon] }))
        .filter((s) => s.Icon);

    return (
        <footer className="bg-footer text-footer-foreground">
            <div className="h-1 w-full bg-gradient-to-r from-primary via-secondary to-primary" />

            <Container className="py-12">
                <div className="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    {/* Col 1: Logo + Tagline */}
                    <div className="space-y-4">
                        <Link href="/" className="cursor-pointer inline-block">
                            {appData.light_logo && (
                                <img src={appData.light_logo} alt={appData.name || 'Logo'} width={160} height={40} className="h-10 w-auto" />
                            )}
                        </Link>
                        <p className="max-w-xs text-sm leading-relaxed text-footer-foreground/70">
                            {appData.tagline || 'Building trust through quality and innovation.'}
                        </p>
                    </div>

                    {/* Col 2: Quick Links */}
                    <div>
                        <h3 className="mb-4 text-sm font-semibold uppercase tracking-wider text-footer-foreground">Quick Links</h3>
                        <ul className="space-y-2.5 text-sm">
                            {important_links.map((link: ImportantLink) => (
                                <li key={link.id}>
                                    <Link href={link.href} className="cursor-pointer text-footer-foreground/70 transition-colors hover:text-primary">
                                        {link.name}
                                    </Link>
                                </li>
                            ))}
                        </ul>
                    </div>

                    {/* Col 3: Contact Info */}
                    <div>
                        <h3 className="mb-4 text-sm font-semibold uppercase tracking-wider text-footer-foreground">Contact Us</h3>
                        <ul className="space-y-3 text-sm">
                            <li className="flex items-start gap-2.5">
                                <Phone className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                                <a href={`tel:${appData.phone}`} className="cursor-pointer text-footer-foreground/70 transition-colors hover:text-footer-foreground">
                                    {appData.phone}
                                </a>
                            </li>
                            {appData.phone2 && (
                                <li className="flex items-start gap-2.5">
                                    <Phone className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                                    <a href={`tel:${appData.phone2}`} className="cursor-pointer text-footer-foreground/70 transition-colors hover:text-footer-foreground">
                                        {appData.phone2}
                                    </a>
                                </li>
                            )}
                            <li className="flex items-start gap-2.5">
                                <Mail className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                                <EmailImageLink
                                    email={appData.email}
                                    variant="plain"
                                    color="#ffffff"
                                    fontSize={16}
                                    fontWeight={400}
                                    className="inline-block cursor-pointer font-normal text-footer-foreground/70 transition-colors hover:text-footer-foreground"
                                    imgClassName="inline-block h-[16px] w-auto max-w-[280px] align-[-2px]"
                                />
                            </li>
                            {(appData.postal_address?.streetAddress || appData.address) && (
                                <li className="flex items-start gap-2.5">
                                    <MapPin className="mt-0.5 h-4 w-4 shrink-0 text-primary" />
                                    <address className="text-footer-foreground/70 not-italic" itemScope itemType="https://schema.org/PostalAddress">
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
                                </li>
                            )}
                        </ul>
                    </div>

                    {/* Col 4: Social */}
                    <div>
                        <h3 className="mb-4 text-sm font-semibold uppercase tracking-wider text-footer-foreground">Follow Us</h3>
                        <div className="flex flex-wrap gap-2.5">
                            {socialLinks.map(({ url, label, Icon }) => (
                                <a key={label} href={url} target="_blank" rel="noreferrer" aria-label={label} className="flex h-9 w-9 cursor-pointer items-center justify-center rounded-div border border-border text-footer-foreground/70 transition-all hover:-translate-y-0.5 hover:border-primary hover:text-primary">
                                    <Icon className="h-3.5 w-3.5" />
                                </a>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Bottom bar */}
                <div className="mt-10 border-t border-border pt-6 text-center text-xs text-footer-foreground/70">
                    {footerData.copyright} · {footerData.developed_by}{' '}
                    <a href={footerData.developed_by_url} target="_blank" rel="noreferrer" className="cursor-pointer hover:underline hover:text-footer-foreground">
                        {footerData.developed_by_name}
                    </a>
                </div>
            </Container>
        </footer>
    );
};

export default FooterVersion2;

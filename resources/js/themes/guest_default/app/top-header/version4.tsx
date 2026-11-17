import { usePage } from '@inertiajs/react';
import React from 'react';
import AppearanceToggleDropdown from '@/components/ui/display/appearance-dropdown';
import { EmailImageLink, resolvePublicEmail } from '@/components/ui/email-image-link';
import { Container } from '@/components/ui/layout/container';
import type { SharedData } from '@/types';
import { Mail, MapPin, Phone } from 'lucide-react';

interface AppData {
    email?: string;
    phone?: string;
    address?: string;
}

interface TopHeaderPageProps extends SharedData {
    appData: AppData;
}

/**
 * Version 4 — Minimal centered contact bar
 * Phone, email, and address centered in a single line.
 * Theme toggle on the right. Clean and subtle with muted background.
 */
const TopHeaderVersion4: React.FC = () => {
    const { appData } = usePage<TopHeaderPageProps>().props;

    const contactItems = [
        appData.phone && {
            href: `tel:${appData.phone}`,
            icon: Phone,
            text: appData.phone,
            isEmail: false,
        },
        resolvePublicEmail(appData) !== '' && {
            href: undefined,
            icon: Mail,
            text: '',
            isEmail: true,
        },
        appData.address && {
            href: undefined,
            icon: MapPin,
            text: appData.address,
            isEmail: false,
        },
    ].filter(Boolean) as { href?: string; icon: React.FC<{ className?: string }>; text: string; isEmail: boolean }[];

    return (
        <div className="hidden border-b border-border bg-muted/50 sm:block">
            <Container className="mx-auto flex items-center justify-between px-4 py-1.5 text-xs text-muted-foreground">
                {/* Center: Contact items */}
                <div className="flex flex-1 items-center justify-center gap-5">
                    {contactItems.map((item, idx) => {
                        const Icon = item.icon;

                        if (item.isEmail) {
                            return (
                                <React.Fragment key={idx}>
                                    {idx > 0 && <span className="h-3 w-px bg-border" />}
                                    <EmailImageLink
                                        variant="plain"
                                        color="475569"
                                        darkColor="9aa4b2"
                                        fontSize={12}
                                        prefix={<Icon className="h-3 w-3 text-primary" />}
                                        prefixClassName="gap-1.5"
                                        className="inline-flex cursor-pointer items-center gap-1.5 transition-colors hover:text-primary"
                                    />
                                </React.Fragment>
                            );
                        }

                        const content = (
                            <span className="inline-flex items-center gap-1.5">
                                <Icon className="h-3 w-3 text-primary" />
                                <span>{item.text}</span>
                            </span>
                        );

                        return (
                            <React.Fragment key={idx}>
                                {idx > 0 && (
                                    <span className="h-3 w-px bg-border" />
                                )}
                                {item.href ? (
                                    <a
                                        href={item.href}
                                        className="cursor-pointer transition-colors hover:text-primary"
                                    >
                                        {content}
                                    </a>
                                ) : (
                                    <span>{content}</span>
                                )}
                            </React.Fragment>
                        );
                    })}
                </div>

                {/* Right: Theme toggle */}
                <AppearanceToggleDropdown />
            </Container>
        </div>
    );
};

export default TopHeaderVersion4;

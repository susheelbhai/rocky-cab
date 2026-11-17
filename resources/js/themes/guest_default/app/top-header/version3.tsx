import { usePage } from '@inertiajs/react';
import React from 'react';
import {
    FaFacebookF,
    FaInstagram,
    FaLinkedinIn,
    FaXTwitter,
    FaYoutube,
} from 'react-icons/fa6';
import AppearanceToggleDropdown from '@/components/ui/display/appearance-dropdown';
import { EmailImageLink } from '@/components/ui/email-image-link';
import { Container } from '@/components/ui/layout/container';
import type { SharedData } from '@/types';
import { Mail, Phone } from 'lucide-react';

interface AppData {
    email?: string;
    phone?: string;
    announcement?: string;
    facebook?: string;
    twitter?: string;
    linkedin?: string;
    instagram?: string;
    youtube?: string;
}

interface TopHeaderPageProps extends SharedData {
    appData: AppData;
}

/**
 * Version 3 — Dark gradient with centered announcement
 * Contact on left, announcement/marquee center, social icons + toggle on right.
 * Bold gradient background from primary to a darker shade.
 */
const TopHeaderVersion3: React.FC = () => {
    const { appData } = usePage<TopHeaderPageProps>().props;

    const socialLinks = [
        { url: appData.facebook, label: 'Facebook', Icon: FaFacebookF },
        { url: appData.twitter, label: 'X (Twitter)', Icon: FaXTwitter },
        { url: appData.linkedin, label: 'LinkedIn', Icon: FaLinkedinIn },
        { url: appData.instagram, label: 'Instagram', Icon: FaInstagram },
        { url: appData.youtube, label: 'YouTube', Icon: FaYoutube },
    ].filter((s) => s.url);

    return (
        <div className="hidden bg-gradient-to-r from-primary to-primary/80 text-primary-foreground sm:block dark:from-background dark:to-background dark:border-b dark:border-border dark:text-foreground">
            <Container className="mx-auto flex items-center justify-between px-4 py-2 text-xs">
                {/* Left: Phone + Email */}
                <div className="flex items-center gap-4">
                    {appData.phone && (
                        <a
                            href={`tel:${appData.phone}`}
                            className="inline-flex cursor-pointer items-center gap-1.5 transition-opacity hover:opacity-80"
                        >
                            <Phone className="h-3 w-3" aria-hidden />
                            <span>{appData.phone}</span>
                        </a>
                    )}
                    <EmailImageLink
                        variant="plain"
                        color="ffffff"
                        fontSize={12}
                        prefix={<Mail className="h-3 w-3" aria-hidden />}
                        prefixClassName="gap-1.5"
                        className="inline-flex cursor-pointer items-center gap-1.5 transition-opacity hover:opacity-80"
                    />
                </div>

                {/* Center: Announcement */}
                {appData.announcement && (
                    <div className="hidden flex-1 justify-center lg:flex">
                        <span className="animate-pulse text-xs font-medium opacity-90">
                            {appData.announcement}
                        </span>
                    </div>
                )}

                {/* Right: Social icons + Theme toggle */}
                <div className="flex items-center gap-3">
                    {socialLinks.length > 0 && (
                        <div className="flex items-center gap-2">
                            {socialLinks.map(({ url, label, Icon }) => (
                                <a
                                    key={label}
                                    href={url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label={label}
                                    className="flex h-6 w-6 cursor-pointer items-center justify-center rounded-full bg-primary-foreground/10 text-primary-foreground/80 transition-all hover:bg-primary-foreground/20 hover:text-primary-foreground dark:bg-muted dark:text-muted-foreground dark:hover:bg-accent dark:hover:text-foreground"
                                >
                                    <Icon className="h-2.5 w-2.5" />
                                </a>
                            ))}
                        </div>
                    )}

                    <span className="h-3 w-px bg-primary-foreground/30 dark:bg-border" />

                    <AppearanceToggleDropdown />
                </div>
            </Container>
        </div>
    );
};

export default TopHeaderVersion3;

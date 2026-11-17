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
 * Version 2 — Solid primary background
 * Phone + email on left, social icons on right.
 * Compact single-line bar, hidden on mobile.
 */
const TopHeaderVersion2: React.FC = () => {
    const { appData } = usePage<TopHeaderPageProps>().props;

    const socialLinks = [
        { url: appData.facebook, label: 'Facebook', Icon: FaFacebookF },
        { url: appData.twitter, label: 'X (Twitter)', Icon: FaXTwitter },
        { url: appData.linkedin, label: 'LinkedIn', Icon: FaLinkedinIn },
        { url: appData.instagram, label: 'Instagram', Icon: FaInstagram },
        { url: appData.youtube, label: 'YouTube', Icon: FaYoutube },
    ].filter((s) => s.url);

    return (
        <div className="hidden bg-primary text-primary-foreground sm:block">
            <Container className="mx-auto flex items-center justify-between px-4 py-1.5 text-xs">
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

                {/* Right: Social icons + Theme toggle */}
                <div className="flex items-center gap-3">
                    {socialLinks.length > 0 && (
                        <div className="flex items-center gap-2.5">
                            {socialLinks.map(({ url, label, Icon }) => (
                                <a
                                    key={label}
                                    href={url}
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label={label}
                                    className="cursor-pointer text-primary-foreground/80 transition-opacity hover:opacity-100 hover:text-primary-foreground"
                                >
                                    <Icon className="h-3 w-3" />
                                </a>
                            ))}
                        </div>
                    )}

                    <span className="h-3 w-px bg-primary-foreground/30" />

                    <AppearanceToggleDropdown />
                </div>
            </Container>
        </div>
    );
};

export default TopHeaderVersion2;

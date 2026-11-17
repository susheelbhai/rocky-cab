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
import { Container } from '@/components/ui/layout/container';
import { EmailImageLink } from '@/components/ui/email-image-link';
import type { SharedData } from '@/types';
import { Mail } from 'lucide-react';

interface AppData {
    email?: string;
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
 * Version 1 — Light background with border
 * Email + working hours on left, social icons + theme toggle on right.
 * Rounded social icon buttons with hover lift effect.
 */
const TopHeaderVersion1: React.FC = () => {
    const { appData } = usePage<TopHeaderPageProps>().props;

    return (
        <div className="border-b border-border bg-primary/5 backdrop-blur dark:bg-background/80">
            <Container className="mx-auto flex items-center justify-between px-4 py-2 text-xs text-muted-foreground sm:text-sm">
                {/* Left: Contact + Working hours */}
                <div className="flex items-center gap-3 sm:gap-4">
                    <EmailImageLink
                        email={appData.email}
                        variant="plain"
                        color="000000"
                        darkColor="ffffff"
                        fontSize={18}
                        fontWeight={400}
                        prefix={<Mail className="h-4 w-4 shrink-0 opacity-80" aria-hidden />}
                        className="inline-flex items-center gap-2 font-normal text-foreground transition-colors hover:text-primary"
                        imgClassName="h-[22px] w-auto max-w-[320px]"
                    />

                    <span className="hidden h-4 w-px bg-border md:inline-block" />

                    <span className="hidden text-xs text-foreground/80 md:inline-block">
                        Working:&nbsp;
                        <span className="font-medium text-foreground">
                            8:00am – 5:00pm
                        </span>
                    </span>
                </div>

                {/* Right: Social icons + Theme toggle */}
                <div className="flex items-center gap-3 sm:gap-4">
                    <div className="hidden items-center gap-2 md:flex">
                        {appData.facebook && (
                            <a
                                href={appData.facebook}
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Facebook"
                                className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary"
                            >
                                <FaFacebookF className="h-3.5 w-3.5" />
                            </a>
                        )}
                        {appData.twitter && (
                            <a
                                href={appData.twitter}
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="X (Twitter)"
                                className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary"
                            >
                                <FaXTwitter className="h-3.5 w-3.5" />
                            </a>
                        )}
                        {appData.linkedin && (
                            <a
                                href={appData.linkedin}
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="LinkedIn"
                                className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary"
                            >
                                <FaLinkedinIn className="h-3.5 w-3.5" />
                            </a>
                        )}
                        {appData.instagram && (
                            <a
                                href={appData.instagram}
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="Instagram"
                                className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary"
                            >
                                <FaInstagram className="h-3.5 w-3.5" />
                            </a>
                        )}
                        {appData.youtube && (
                            <a
                                href={appData.youtube}
                                target="_blank"
                                rel="noopener noreferrer"
                                aria-label="YouTube"
                                className="flex h-8 w-8 cursor-pointer items-center justify-center rounded-full border border-border text-muted-foreground transition-all hover:-translate-y-0.5 hover:border-primary/40 hover:bg-primary/5 hover:text-primary"
                            >
                                <FaYoutube className="h-3.5 w-3.5" />
                            </a>
                        )}
                    </div>

                    <span className="hidden h-4 w-px bg-border md:inline-block" />

                    <AppearanceToggleDropdown />
                </div>
            </Container>
        </div>
    );
};

export default TopHeaderVersion1;

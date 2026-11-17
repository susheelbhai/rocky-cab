import { Head, usePage } from '@inertiajs/react';
import { ComingSoonAtmosphere } from './components/coming-soon-atmosphere';
import { ComingSoonCountdown } from './components/coming-soon-countdown';
import { ComingSoonLogo } from './components/coming-soon-logo';
import { ComingSoonNotifyForm } from './components/coming-soon-notify-form';
import type { ComingSoonProps } from './types';
import { useCountdown } from './use-countdown';
import { useReloadAt } from './use-reload-at';

// Centered atmospheric splash
export default function ComingSoonV1() {
    const {
        appName,
        logoMark,
        logoUrl,
        heading,
        badge,
        subtitle,
        copyright,
        liveAtIso,
        newsletterUrl,
        notifyPlaceholder,
        notifyButton,
    } = usePage<ComingSoonProps>().props;
    const parts = useCountdown(liveAtIso);
    useReloadAt(liveAtIso);

    return (
        <ComingSoonAtmosphere className="flex items-center justify-center px-4">
            <Head title={heading} />
            <main className="relative z-10 w-[90%] max-w-[850px] py-10 text-center sm:py-[60px]">
                <ComingSoonLogo url={logoUrl} mark={logoMark} alt={appName} className="mx-auto mb-8 h-14" />
                <span className="rounded-button mb-6 inline-block border border-white/12 bg-white/8 px-[18px] py-2 text-[13px] tracking-widest uppercase">
                    {badge}
                </span>
                <h1 className="mb-6 bg-gradient-to-r from-white via-primary to-white bg-clip-text text-[clamp(3rem,8vw,5.625rem)] leading-none font-extrabold tracking-tighter text-transparent">
                    {heading}
                </h1>
                <p className="mx-auto mb-10 max-w-[600px] text-base leading-relaxed text-muted-foreground sm:text-lg">
                    {subtitle}
                </p>
                <ComingSoonCountdown parts={parts} />
                {newsletterUrl && (
                    <ComingSoonNotifyForm
                        url={newsletterUrl}
                        placeholder={notifyPlaceholder}
                        buttonLabel={notifyButton}
                    />
                )}
                <span className="mt-9 block text-[13px] text-muted-foreground">{copyright}</span>
            </main>
        </ComingSoonAtmosphere>
    );
}

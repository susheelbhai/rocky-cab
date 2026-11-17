import { Head, usePage } from '@inertiajs/react';
import { ComingSoonAtmosphere } from './components/coming-soon-atmosphere';
import { ComingSoonCountdown } from './components/coming-soon-countdown';
import { ComingSoonLogo } from './components/coming-soon-logo';
import { ComingSoonNotifyForm } from './components/coming-soon-notify-form';
import type { ComingSoonProps } from './types';
import { useCountdown } from './use-countdown';
import { useReloadAt } from './use-reload-at';

// Split panel — title and countdown on one side, details on the other
export default function ComingSoonV2() {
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
        <ComingSoonAtmosphere className="flex flex-col lg:flex-row">
            <Head title={heading} />
            <div className="relative z-10 flex flex-1 flex-col justify-center px-8 py-16 lg:px-16">
                <h1 className="mb-10 bg-gradient-to-r from-white via-primary to-white bg-clip-text text-[clamp(2.75rem,7vw,5.5rem)] leading-none font-extrabold tracking-tighter text-transparent">
                    {heading}
                </h1>
                <ComingSoonCountdown parts={parts} className="mb-0 justify-start" />
            </div>
            <div className="relative z-10 flex flex-1 flex-col justify-center border-t border-white/10 px-8 py-16 lg:border-t-0 lg:border-l lg:px-16">
                <div className="max-w-lg">
                    <ComingSoonLogo url={logoUrl} mark={logoMark} alt={appName} className="mb-8 h-14" />
                    <span className="rounded-button mb-6 inline-block border border-white/12 bg-white/8 px-[18px] py-2 text-[13px] tracking-widest uppercase">
                        {badge}
                    </span>
                    <p className="mb-10 text-base leading-relaxed text-muted-foreground sm:text-lg">
                        {subtitle}
                    </p>
                    {newsletterUrl && (
                        <ComingSoonNotifyForm
                            url={newsletterUrl}
                            placeholder={notifyPlaceholder}
                            buttonLabel={notifyButton}
                            className="mx-0"
                        />
                    )}
                    <span className="mt-9 block text-[13px] text-muted-foreground">{copyright}</span>
                </div>
            </div>
        </ComingSoonAtmosphere>
    );
}

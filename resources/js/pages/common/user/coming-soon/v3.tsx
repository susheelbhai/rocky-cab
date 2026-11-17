import { Head, usePage } from '@inertiajs/react';
import { ComingSoonAtmosphere } from './components/coming-soon-atmosphere';
import { ComingSoonCountdown } from './components/coming-soon-countdown';
import { ComingSoonLogo } from './components/coming-soon-logo';
import { ComingSoonNotifyForm } from './components/coming-soon-notify-form';
import type { ComingSoonProps } from './types';
import { useCountdown } from './use-countdown';
import { useReloadAt } from './use-reload-at';

// Full-bleed poster: huge type, countdown strip along the bottom
export default function ComingSoonV3() {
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
        <ComingSoonAtmosphere>
            <Head title={heading} />
            <div className="relative z-10 flex min-h-screen flex-col px-5 py-6 md:px-10 md:py-8">
                <header className="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                    <div className="flex flex-col items-start gap-4">
                        <ComingSoonLogo url={logoUrl} mark={logoMark} alt={appName} className="h-10 md:h-12" />
                        <span className="rounded-button inline-block w-fit border border-white/12 bg-white/8 px-[18px] py-2 text-[13px] tracking-widest uppercase">
                            {badge}
                        </span>
                    </div>
                    {newsletterUrl && (
                        <ComingSoonNotifyForm
                            url={newsletterUrl}
                            placeholder={notifyPlaceholder}
                            buttonLabel={notifyButton}
                            className="mx-0 sm:max-w-md"
                        />
                    )}
                </header>
                <div className="flex min-h-0 flex-1 flex-col justify-end py-10 md:py-14">
                    <span className="mb-3 block text-sm tracking-[0.3em] text-muted-foreground uppercase">
                        {appName}
                    </span>
                    <h1 className="max-w-[96vw] text-left text-[clamp(4.5rem,18vw,13rem)] leading-[0.8] font-extrabold tracking-tighter uppercase">
                        {heading}
                    </h1>
                    <p className="mt-6 max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg">
                        {subtitle}
                    </p>
                </div>
                <ComingSoonCountdown parts={parts} variant="strip" className="mb-0" />
                <span className="mt-4 block text-[13px] text-muted-foreground">{copyright}</span>
            </div>
        </ComingSoonAtmosphere>
    );
}

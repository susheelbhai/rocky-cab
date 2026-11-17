/**
 * DPDP Consent Version 2 — Centered modal with purpose toggles.
 */
import PurposeToggles from './purpose-toggles';
import { useDpdpConsent } from './use-dpdp-consent';

export default function DpdpConsentVersion2() {
    const {
        consent,
        visible,
        saving,
        selected,
        toggle,
        acceptAll,
        rejectOptional,
        save,
    } = useDpdpConsent();

    if (!consent || !visible) {
        return null;
    }

    return (
        <div className="fixed inset-0 z-[80] flex items-center justify-center bg-background/80 p-4">
            <div className="max-h-[90vh] w-full max-w-xl overflow-y-auto rounded-div border border-border bg-card p-6 shadow-lg md:p-8">
                <h2 className="text-2xl font-semibold text-foreground">{consent.title}</h2>
                <p className="mt-3 text-sm text-muted-foreground">{consent.description}</p>
                {consent.data_fiduciary_name && (
                    <p className="mt-2 text-xs text-muted-foreground">
                        Data Fiduciary: {consent.data_fiduciary_name}
                        {consent.grievance_email ? ` · ${consent.grievance_email}` : ''}
                    </p>
                )}

                <div className="mt-6">
                    <PurposeToggles consent={consent} selected={selected} onToggle={toggle} />
                </div>

                <div className="mt-6 flex flex-col gap-2 sm:flex-row sm:flex-wrap sm:justify-end">
                    <a href={consent.privacy_url} className="cursor-pointer self-center text-sm text-primary hover:underline sm:mr-auto">
                        Privacy Policy
                    </a>
                    <button
                        type="button"
                        onClick={rejectOptional}
                        disabled={saving}
                        className="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted"
                    >
                        {consent.reject_label}
                    </button>
                    <button
                        type="button"
                        onClick={save}
                        disabled={saving}
                        className="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted"
                    >
                        {consent.save_label}
                    </button>
                    <button
                        type="button"
                        onClick={acceptAll}
                        disabled={saving}
                        className="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        {consent.accept_label}
                    </button>
                </div>
            </div>
        </div>
    );
}

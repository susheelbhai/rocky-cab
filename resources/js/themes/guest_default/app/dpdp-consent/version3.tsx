/**
 * DPDP Consent Version 3 — Full-page consent gate.
 */
import PurposeToggles from './purpose-toggles';
import { useDpdpConsent } from './use-dpdp-consent';

export default function DpdpConsentVersion3() {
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
        <div className="fixed inset-0 z-[90] overflow-y-auto bg-background">
            <div className="mx-auto flex min-h-full max-w-2xl flex-col justify-center px-4 py-12">
                <p className="text-sm font-semibold uppercase tracking-wider text-primary">Consent required</p>
                <h1 className="mt-2 text-3xl font-bold text-foreground md:text-4xl">{consent.title}</h1>
                <p className="mt-4 text-muted-foreground">{consent.description}</p>
                {consent.data_fiduciary_name && (
                    <div className="mt-6 rounded-div border border-border bg-card p-4 text-sm text-muted-foreground">
                        <div>Data Fiduciary: {consent.data_fiduciary_name}</div>
                        {consent.grievance_email && <div className="mt-1">{consent.grievance_email}</div>}
                    </div>
                )}

                <div className="mt-8">
                    <PurposeToggles consent={consent} selected={selected} onToggle={toggle} />
                </div>

                <div className="mt-8 flex flex-col gap-3">
                    <button
                        type="button"
                        onClick={acceptAll}
                        disabled={saving}
                        className="cursor-pointer rounded-button bg-primary px-4 py-3 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                    >
                        {consent.accept_label}
                    </button>
                    <button
                        type="button"
                        onClick={save}
                        disabled={saving}
                        className="cursor-pointer rounded-button border border-border px-4 py-3 text-sm font-medium text-foreground hover:bg-muted"
                    >
                        {consent.save_label}
                    </button>
                    <button
                        type="button"
                        onClick={rejectOptional}
                        disabled={saving}
                        className="cursor-pointer rounded-button px-4 py-3 text-sm font-medium text-muted-foreground hover:text-foreground"
                    >
                        {consent.reject_label}
                    </button>
                    <a href={consent.privacy_url} className="cursor-pointer text-center text-sm text-primary hover:underline">
                        Privacy Policy
                    </a>
                </div>
            </div>
        </div>
    );
}

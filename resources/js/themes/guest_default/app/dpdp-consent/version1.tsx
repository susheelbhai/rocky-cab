/**
 * DPDP Consent Version 1 — Bottom sticky bar with optional manage drawer.
 */
import PurposeToggles from './purpose-toggles';
import { useDpdpConsent } from './use-dpdp-consent';

export default function DpdpConsentVersion1() {
    const {
        consent,
        visible,
        managing,
        saving,
        selected,
        setManaging,
        toggle,
        acceptAll,
        rejectOptional,
        save,
    } = useDpdpConsent();

    if (!consent || !visible) {
        return null;
    }

    return (
        <div className="fixed inset-x-0 bottom-0 z-[80] border-t border-border bg-card p-4 shadow-lg md:p-6">
            <div className="mx-auto flex max-w-6xl flex-col gap-4">
                <div className="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                    <div className="max-w-3xl">
                        <h2 className="text-lg font-semibold text-foreground">{consent.title}</h2>
                        <p className="mt-2 text-sm text-muted-foreground">{consent.description}</p>
                        {consent.data_fiduciary_name && (
                            <p className="mt-2 text-xs text-muted-foreground">
                                Data Fiduciary: {consent.data_fiduciary_name}
                                {consent.grievance_email ? ` · ${consent.grievance_email}` : ''}
                            </p>
                        )}
                    </div>
                    <div className="flex flex-wrap gap-2">
                        <button
                            type="button"
                            onClick={() => setManaging((open) => !open)}
                            className="cursor-pointer rounded-button border border-border px-4 py-2 text-sm font-medium text-foreground hover:bg-muted"
                        >
                            {consent.manage_label}
                        </button>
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
                            onClick={acceptAll}
                            disabled={saving}
                            className="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                        >
                            {consent.accept_label}
                        </button>
                    </div>
                </div>

                {managing && (
                    <div className="border-t border-border pt-4">
                        <PurposeToggles consent={consent} selected={selected} onToggle={toggle} />
                        <div className="mt-4 flex flex-wrap items-center justify-between gap-3">
                            <a href={consent.privacy_url} className="cursor-pointer text-sm text-primary hover:underline">
                                Privacy Policy
                            </a>
                            <button
                                type="button"
                                onClick={save}
                                disabled={saving}
                                className="cursor-pointer rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90"
                            >
                                {consent.save_label}
                            </button>
                        </div>
                    </div>
                )}
            </div>
        </div>
    );
}

import { type DpdpConsentData } from './types';

export default function PurposeToggles({
    consent,
    selected,
    onToggle,
}: {
    consent: DpdpConsentData;
    selected: Record<string, boolean>;
    onToggle: (key: string, required: boolean) => void;
}) {
    return (
        <ul className="space-y-3">
            {(consent.purposes ?? []).map((purpose) => (
                <li key={purpose.key} className="rounded-div border border-border bg-card p-4">
                    <div className="flex items-start justify-between gap-4">
                        <div>
                            <div className="text-sm font-semibold text-foreground">{purpose.title}</div>
                            <p className="mt-1 text-sm text-muted-foreground">{purpose.description}</p>
                        </div>
                        <button
                            type="button"
                            role="switch"
                            aria-checked={selected[purpose.key] ? 'true' : 'false'}
                            disabled={purpose.required}
                            onClick={() => onToggle(purpose.key, purpose.required)}
                            className={`relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full transition ${
                                selected[purpose.key] ? 'bg-primary' : 'bg-input-border'
                            } ${purpose.required ? 'cursor-not-allowed opacity-60' : ''}`}
                        >
                            <span
                                className={`inline-block h-5 w-5 transform rounded-full bg-primary-foreground transition ${
                                    selected[purpose.key] ? 'translate-x-5' : 'translate-x-0.5'
                                }`}
                            />
                        </button>
                    </div>
                </li>
            ))}
        </ul>
    );
}

import { router, usePage } from '@inertiajs/react';
import { useEffect, useState } from 'react';
import type { SharedData } from '@/types';
import { type DpdpConsentData } from './types';

export function useDpdpConsent() {
    const page = usePage<SharedData>();
    const consent = (page.props.dpdpConsent as DpdpConsentData | null) ?? null;
    const hasConsent = Boolean(page.props.hasDpdpConsent);
    const [visible, setVisible] = useState(false);
    const [managing, setManaging] = useState(false);
    const [saving, setSaving] = useState(false);
    const [selected, setSelected] = useState<Record<string, boolean>>({});

    useEffect(() => {
        if (!consent?.is_active || hasConsent) {
            setVisible(false);

            return;
        }

        const initial: Record<string, boolean> = {};
        for (const purpose of consent.purposes ?? []) {
            initial[purpose.key] = true;
        }
        setSelected(initial);
        setVisible(true);
    }, [consent, hasConsent]);

    const toggle = (key: string, required: boolean) => {
        if (required) {
            return;
        }

        setSelected((current) => ({
            ...current,
            [key]: !current[key],
        }));
    };

    const submit = (choices: Record<string, boolean>) => {
        if (!consent?.store_url) {
            return;
        }

        const purposes: Record<string, number> = {};
        for (const [key, value] of Object.entries(choices)) {
            purposes[key] = value ? 1 : 0;
        }

        setSaving(true);
        router.post(consent.store_url, { purposes }, {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => setVisible(false),
            onFinish: () => setSaving(false),
        });
    };

    const acceptAll = () => {
        const next: Record<string, boolean> = {};
        for (const purpose of consent?.purposes ?? []) {
            next[purpose.key] = true;
        }
        setSelected(next);
        submit(next);
    };

    const rejectOptional = () => {
        const next: Record<string, boolean> = {};
        for (const purpose of consent?.purposes ?? []) {
            next[purpose.key] = Boolean(purpose.required);
        }
        setSelected(next);
        submit(next);
    };

    const save = () => {
        const next = { ...selected };
        for (const purpose of consent?.purposes ?? []) {
            if (purpose.required) {
                next[purpose.key] = true;
            }
        }
        setSelected(next);
        submit(next);
    };

    return {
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
    };
}

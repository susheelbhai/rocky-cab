import { useEffect } from 'react';

const MAX_TIMEOUT_MS = 2_147_483_647;

export function scheduleReloadAt(iso: string | null): () => void {
    if (!iso) {
        return () => {};
    }

    const target = Date.parse(iso);

    if (Number.isNaN(target)) {
        return () => {};
    }

    let id = 0;

    const schedule = (): void => {
        const wait = target - Date.now();

        if (wait <= 0) {
            return;
        }

        id = window.setTimeout(() => {
            if (Date.now() >= target) {
                window.location.reload();
                return;
            }

            schedule();
        }, Math.min(wait, MAX_TIMEOUT_MS));
    };

    schedule();

    return () => window.clearTimeout(id);
}

export function useReloadAt(iso: string | null): void {
    useEffect(() => scheduleReloadAt(iso), [iso]);
}

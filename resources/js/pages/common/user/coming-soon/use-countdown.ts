import { useEffect, useState } from 'react';

export type CountdownParts = {
    days: string;
    hours: string;
    minutes: string;
    seconds: string;
};

export function remainingFrom(iso: string | null): CountdownParts {
    const zero: CountdownParts = {
        days: '00',
        hours: '00',
        minutes: '00',
        seconds: '00',
    };

    if (!iso) {
        return zero;
    }

    const distance = new Date(iso).getTime() - Date.now();

    if (Number.isNaN(distance) || distance <= 0) {
        return zero;
    }

    const pad = (value: number): string => String(value).padStart(2, '0');

    return {
        days: pad(Math.floor(distance / 86_400_000)),
        hours: pad(Math.floor((distance % 86_400_000) / 3_600_000)),
        minutes: pad(Math.floor((distance % 3_600_000) / 60_000)),
        seconds: pad(Math.floor((distance % 60_000) / 1000)),
    };
}

export function useCountdown(iso: string | null): CountdownParts {
    const [parts, setParts] = useState(() => remainingFrom(iso));

    useEffect(() => {
        setParts(remainingFrom(iso));

        const id = window.setInterval(() => {
            setParts(remainingFrom(iso));
        }, 1000);

        return () => window.clearInterval(id);
    }, [iso]);

    return parts;
}

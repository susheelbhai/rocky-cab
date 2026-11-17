import { router } from '@inertiajs/react';
import { useEffect, useRef, useState } from 'react';

/**
 * Debounced search hook for admin index pages.
 *
 * @param routeName  - Ziggy route name for the index page (e.g. 'admin.user.index')
 * @param initial    - Initial search value from server-side `filters.search`
 * @param delay      - Debounce delay in ms (default 400)
 */
export function useTableSearch(
    routeName: string,
    initial: string = '',
    delay: number = 400,
    preserveParams: Record<string, string | number | undefined> = {},
) {
    const [search, setSearch] = useState<string>(initial);
    const isMounted = useRef(false);
    const debounceRef = useRef<ReturnType<typeof setTimeout> | null>(null);
    const preserveParamsRef = useRef(preserveParams);

    preserveParamsRef.current = preserveParams;

    useEffect(() => {
        if (!isMounted.current) {
            isMounted.current = true;
            return;
        }

        if (debounceRef.current) {
            clearTimeout(debounceRef.current);
        }

        debounceRef.current = setTimeout(() => {
            const params: Record<string, string | number> = {};

            Object.entries(preserveParamsRef.current).forEach(([key, value]) => {
                if (value !== undefined && value !== null && value !== '') {
                    params[key] = value;
                }
            });

            if (search) {
                params.search = search;
            }

            router.get(route(routeName), params, {
                preserveScroll: true,
                preserveState: true,
                replace: true,
            });
        }, delay);

        return () => {
            if (debounceRef.current) {
                clearTimeout(debounceRef.current);
            }
        };
    }, [search, routeName, delay]);

    return { search, setSearch };
}

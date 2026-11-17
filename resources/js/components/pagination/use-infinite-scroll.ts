import { useCallback, useEffect, useRef, useState } from 'react';
import { type Paginator } from './types';

interface UseInfiniteScrollOptions<T> {
    initialData: Paginator<T>;
    route: string;
    filters?: Record<string, string | number | undefined>;
}

interface UseInfiniteScrollReturn<T> {
    items: T[];
    loading: boolean;
    hasMore: boolean;
    currentPage: number;
    observerTarget: React.RefObject<HTMLDivElement | null>;
    loadMore: () => void;
}

export function useInfiniteScroll<T extends { id: number | string }>({
    initialData,
    route: routeUrl,
    filters = {},
}: UseInfiniteScrollOptions<T>): UseInfiniteScrollReturn<T> {
    const [items, setItems] = useState<T[]>(initialData?.data || []);
    const [currentPage, setCurrentPage] = useState(initialData?.current_page || 1);
    const [nextPageUrl, setNextPageUrl] = useState<string | null>(initialData?.next_page_url ?? null);
    const [loading, setLoading] = useState(false);
    const observerTarget = useRef<HTMLDivElement | null>(null);
    const prevFiltersRef = useRef(JSON.stringify(filters));
    const prevInitialDataRef = useRef(initialData);

    // Reset when filters change or Inertia replaces first-page props
    useEffect(() => {
        const filtersChanged = JSON.stringify(filters) !== prevFiltersRef.current;
        const dataChanged = initialData !== prevInitialDataRef.current;
        if (filtersChanged || dataChanged) {
            prevFiltersRef.current = JSON.stringify(filters);
            prevInitialDataRef.current = initialData;
            setItems(initialData?.data || []);
            setCurrentPage(initialData?.current_page || 1);
            setNextPageUrl(initialData?.next_page_url ?? null);
        }
    }, [filters, initialData]);

    const loadMore = useCallback(async () => {
        if (loading || !nextPageUrl) return;
        setLoading(true);
        try {
            const nextPage = currentPage + 1;
            const params = new URLSearchParams({ page: String(nextPage) });

            // Append active filters
            Object.entries(filters).forEach(([key, value]) => {
                if (value !== undefined && value !== '') {
                    params.append(key, String(value));
                }
            });

            const response = await fetch(`${routeUrl}?${params}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });
            const data: Paginator<T> = await response.json();
            const newItems = data?.data || [];

            if (newItems.length > 0) {
                setItems((prev) => {
                    const existingIds = new Set(prev.map((item) => item.id));
                    return [...prev, ...newItems.filter((item) => !existingIds.has(item.id))];
                });
                setCurrentPage(data.current_page || nextPage);
                setNextPageUrl(data.next_page_url ?? null);
            } else {
                setNextPageUrl(null);
            }
        } catch (error) {
            console.error('Error loading more items:', error);
        } finally {
            setLoading(false);
        }
    }, [loading, nextPageUrl, currentPage, filters, routeUrl]);

    // IntersectionObserver for infinite scroll
    useEffect(() => {
        const el = observerTarget.current;
        if (!el) return;
        const observer = new IntersectionObserver(
            (entries) => {
                if (entries[0].isIntersecting && !loading && !!nextPageUrl) {
                    loadMore();
                }
            },
            { threshold: 0.1 },
        );
        observer.observe(el);
        return () => observer.unobserve(el);
    }, [loading, nextPageUrl, loadMore]);

    return {
        items,
        loading,
        hasMore: !!nextPageUrl,
        currentPage,
        observerTarget,
        loadMore,
    };
}

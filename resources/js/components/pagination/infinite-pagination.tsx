import { Loader2 } from 'lucide-react';
import { type Paginator } from './types';
import { useInfiniteScroll } from './use-infinite-scroll';

interface InfinitePaginationProps<T extends { id: number | string }> {
    data: Paginator<T>;
    route: string;
    filters?: Record<string, string | number | undefined>;
    children: (items: T[]) => React.ReactNode;
}

export default function InfinitePagination<T extends { id: number | string }>({
    data,
    route: routeUrl,
    filters = {},
    children,
}: InfinitePaginationProps<T>) {
    const { items, loading, hasMore, currentPage, observerTarget } = useInfiniteScroll<T>({
        initialData: data,
        route: routeUrl,
        filters,
    });

    return (
        <>
            {children(items)}

            {loading && (
                <div className="flex items-center justify-center py-8">
                    <Loader2 className="h-6 w-6 animate-spin text-primary" />
                    <span className="ml-2 text-sm text-muted-foreground">Loading more…</span>
                </div>
            )}

            {hasMore && <div ref={observerTarget} className="h-10" />}

            {!hasMore && items.length > 0 && !loading && currentPage > 1 && (
                <div className="py-8 text-center">
                    <span className="text-sm text-muted-foreground">You've reached the end</span>
                </div>
            )}
        </>
    );
}

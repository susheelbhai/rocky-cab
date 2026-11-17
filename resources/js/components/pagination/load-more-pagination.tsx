import { Loader2 } from 'lucide-react';
import { type Paginator } from './types';
import { useInfiniteScroll } from './use-infinite-scroll';

interface LoadMorePaginationProps<T extends { id: number | string }> {
    data: Paginator<T>;
    route: string;
    filters?: Record<string, string | number | undefined>;
    children: (items: T[]) => React.ReactNode;
    buttonLabel?: string;
}

export default function LoadMorePagination<T extends { id: number | string }>({
    data,
    route: routeUrl,
    filters = {},
    children,
    buttonLabel = 'Load More',
}: LoadMorePaginationProps<T>) {
    const { items, loading, hasMore, currentPage, loadMore } = useInfiniteScroll<T>({
        initialData: data,
        route: routeUrl,
        filters,
    });

    return (
        <>
            {children(items)}

            {hasMore && (
                <div className="flex justify-center py-8">
                    <button
                        onClick={loadMore}
                        disabled={loading}
                        className="cursor-pointer rounded-button bg-primary px-6 py-2.5 text-sm font-medium text-primary-foreground transition hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {loading ? (
                            <span className="flex items-center gap-2">
                                <Loader2 className="h-4 w-4 animate-spin" />
                                Loading…
                            </span>
                        ) : (
                            buttonLabel
                        )}
                    </button>
                </div>
            )}

            {!hasMore && items.length > 0 && !loading && currentPage > 1 && (
                <div className="py-8 text-center">
                    <span className="text-sm text-muted-foreground">You've reached the end</span>
                </div>
            )}
        </>
    );
}

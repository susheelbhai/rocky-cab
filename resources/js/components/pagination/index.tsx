import ClassicPagination from './classic-pagination';
import InfinitePagination from './infinite-pagination';
import LoadMorePagination from './load-more-pagination';
import { type Paginator } from './types';

type PaginationType = 'classic' | 'infinite' | 'load_more';

interface BasePaginationProps<T extends { id: number | string }> {
    data: Paginator<T>;
    type?: PaginationType;
    route?: string;
    filters?: Record<string, string | number | undefined>;
    children?: (items: T[]) => React.ReactNode;
    buttonLabel?: string;
}

export default function PaginationWrapper<T extends { id: number | string }>({
    data,
    type = 'classic',
    route: routeUrl,
    filters = {},
    children,
    buttonLabel,
}: BasePaginationProps<T>) {
    if (type === 'classic') {
        return (
            <>
                {children && children(data?.data || [])}
                <ClassicPagination data={data} />
            </>
        );
    }

    if (!routeUrl) {
        console.warn('PaginationWrapper: "route" prop is required for infinite/load-more types');
        return (
            <>
                {children && children(data?.data || [])}
                <ClassicPagination data={data} />
            </>
        );
    }

    if (!children) {
        console.warn('PaginationWrapper: "children" render prop is required for infinite/load-more types');
        return null;
    }

    if (type === 'infinite') {
        return (
            <InfinitePagination<T> data={data} route={routeUrl} filters={filters}>
                {children}
            </InfinitePagination>
        );
    }

    if (type === 'load_more') {
        return (
            <LoadMorePagination<T> data={data} route={routeUrl} filters={filters} buttonLabel={buttonLabel}>
                {children}
            </LoadMorePagination>
        );
    }

    return null;
}

export { ClassicPagination, InfinitePagination, LoadMorePagination };
export type { Paginator, PaginationType };

import { type RoutesEmptyState } from '../types';

export default function RoutesEmptyStateBox({ emptyState }: { emptyState: RoutesEmptyState }) {
    return (
        <div className="rounded-div border border-border bg-card p-10 text-center">
            <div className="text-muted-foreground">{emptyState.message}</div>
            <a
                href={emptyState.cta_url}
                className="mt-4 inline-flex h-10 cursor-pointer items-center justify-center rounded-button bg-primary px-5 text-sm font-medium text-primary-foreground hover:bg-primary/90"
            >
                {emptyState.cta_label}
            </a>
        </div>
    );
}

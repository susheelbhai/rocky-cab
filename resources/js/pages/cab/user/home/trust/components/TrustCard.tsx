import type { TrustPoint } from './types';

export default function TrustCard({ point }: { point: TrustPoint }) {
    return (
        <div className="rounded-div border border-border bg-card p-5 text-card-foreground">
            <h3 className="text-lg font-semibold text-foreground">{point.title}</h3>
            <p className="mt-2 text-sm text-muted-foreground">{point.description}</p>
        </div>
    );
}

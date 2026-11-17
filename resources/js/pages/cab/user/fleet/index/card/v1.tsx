// Fleet card v1 — vertical image + details card
import { Link } from '@inertiajs/react';
import { type CardComponentProps } from '../components/types';

export default function CardV1({ item }: CardComponentProps) {
    return (
        <Link href={item.url} className="group block cursor-pointer">
            <div className="flex h-full flex-col overflow-hidden rounded-div bg-card ring-1 ring-border transition-all hover:-translate-y-1 hover:shadow-lg hover:ring-primary/30">
                <div className="h-44 overflow-hidden bg-muted">
                    <img src={item.display_img} alt={item.name} className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                </div>
                <div className="flex flex-1 flex-col p-5">
                    <span className="mb-2 text-[11px] font-bold uppercase tracking-widest text-primary">{item.category_label}</span>
                    <h3 className="text-lg font-bold transition-colors group-hover:text-primary">{item.name}</h3>
                    <div className="mt-2 flex items-center gap-3 text-sm text-muted-foreground">
                        <span>{item.seats} seats</span>
                        {item.has_ac && <span>AC</span>}
                    </div>
                    <div className="mt-3 font-semibold text-foreground">{item.rate_per_km_formatted}</div>
                </div>
            </div>
        </Link>
    );
}

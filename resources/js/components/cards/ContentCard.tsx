import { Link } from '@inertiajs/react';
import { type CardData } from './types';

interface ContentCardProps {
    item: CardData;
    href: string;
}

export default function ContentCard({ item, href }: ContentCardProps) {
    return (
        <Link href={href} className="group block cursor-pointer">
            <div className="flex h-full flex-col overflow-hidden rounded-div ring-1 ring-border transition-all hover:-translate-y-1 hover:shadow-lg hover:ring-primary/30">
                {item.display_img && (
                    <div className="h-44 overflow-hidden">
                        <img src={item.display_img} alt={item.title} className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                )}
                <div className="flex flex-1 flex-col bg-card p-5">
                    {item.category && <span className="mb-2 text-[11px] font-bold uppercase tracking-widest text-primary">{item.category}</span>}
                    <h3 className="text-lg font-bold transition-colors group-hover:text-primary">{item.title}</h3>
                    <p className="mt-2 line-clamp-2 text-sm text-muted-foreground">{item.short_description}</p>
                </div>
            </div>
        </Link>
    );
}

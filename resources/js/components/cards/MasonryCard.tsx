import { Link } from '@inertiajs/react';
import { type CardData } from './types';

interface MasonryCardProps {
    item: CardData;
    href: string;
    index: number;
}

export default function MasonryCard({ item, href, index }: MasonryCardProps) {
    return (
        <Link href={href} className="group mb-6 block cursor-pointer break-inside-avoid">
            <div className="overflow-hidden rounded-div bg-card ring-1 ring-border transition-all hover:ring-primary/30 hover:shadow-lg">
                {item.display_img && (
                    <div className={`overflow-hidden ${index % 3 === 0 ? 'h-56' : 'h-40'}`}>
                        <img src={item.display_img} alt={item.title} className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                )}
                <div className="p-5">
                    {item.category && <span className="mb-2 inline-block rounded-full bg-primary/10 px-3 py-0.5 text-[10px] font-bold uppercase tracking-widest text-primary">{item.category}</span>}
                    <h3 className="text-base font-bold transition-colors group-hover:text-primary md:text-lg">{item.title}</h3>
                    <p className="mt-2 line-clamp-3 text-sm text-muted-foreground">{item.short_description}</p>
                </div>
            </div>
        </Link>
    );
}

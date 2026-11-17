import { Link } from '@inertiajs/react';
import { type CardData } from './types';

interface FeaturedCardProps {
    item: CardData;
    href: string;
}

export default function FeaturedCard({ item, href }: FeaturedCardProps) {
    return (
        <Link href={href} className="group mb-12 block cursor-pointer">
            <div className="grid overflow-hidden rounded-div ring-1 ring-border md:grid-cols-2">
                {item.display_img && (
                    <div className="h-56 overflow-hidden md:h-auto">
                        <img src={item.display_img} alt={item.title} className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                )}
                <div className="flex flex-col justify-center bg-card p-8 md:p-12">
                    {item.category && <span className="mb-3 text-xs font-bold uppercase tracking-widest text-primary">{item.category}</span>}
                    <h2 className="text-2xl font-bold transition-colors group-hover:text-primary md:text-3xl">{item.title}</h2>
                    <p className="mt-3 line-clamp-3 text-muted-foreground">{item.short_description}</p>
                    <span className="mt-5 text-sm font-semibold text-primary">Read Article →</span>
                </div>
            </div>
        </Link>
    );
}

import { Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { type CardData } from './types';

interface ListCardProps {
    item: CardData;
    href: string;
}

export default function ListCard({ item, href }: ListCardProps) {
    return (
        <Link href={href} className="group block cursor-pointer">
            <div className="flex overflow-hidden rounded-div border border-border bg-card transition-all hover:border-primary/30 hover:shadow-lg">
                {item.display_img && (
                    <div className="hidden w-48 shrink-0 overflow-hidden sm:block md:w-56">
                        <img src={item.display_img} alt={item.title} className="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105" />
                    </div>
                )}
                <div className="flex flex-1 items-center justify-between gap-4 p-5 md:p-7">
                    <div>
                        {item.category && <span className="mb-1 block text-[11px] font-bold uppercase tracking-widest text-primary">{item.category}</span>}
                        <h3 className="text-lg font-bold transition-colors group-hover:text-primary md:text-xl">{item.title}</h3>
                        <p className="mt-2 line-clamp-2 text-sm text-muted-foreground">{item.short_description}</p>
                    </div>
                    <div className="shrink-0">
                        <div className="flex h-10 w-10 items-center justify-center rounded-full bg-muted transition-all group-hover:bg-primary group-hover:text-primary-foreground">
                            <ArrowRight className="h-4 w-4" />
                        </div>
                    </div>
                </div>
            </div>
        </Link>
    );
}

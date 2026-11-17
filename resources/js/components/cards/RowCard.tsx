import { Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { type CardData } from './types';

interface RowCardProps {
    item: CardData;
    href: string;
}

export default function RowCard({ item, href }: RowCardProps) {
    return (
        <Link href={href} className="group block cursor-pointer">
            <div className="flex overflow-hidden rounded-div border border-border bg-card transition-all duration-300 hover:border-primary/30 hover:shadow-lg">
                <div className="w-1.5 shrink-0 bg-primary/20 transition-colors group-hover:bg-primary" />
                <div className="flex flex-1 items-center gap-4 p-5 md:gap-6 md:p-7">
                    {item.display_img && (
                        <div className="hidden shrink-0 sm:block">
                            <div className="h-16 w-16 overflow-hidden rounded-div ring-1 ring-border">
                                <img src={item.display_img} alt={item.title} className="h-full w-full object-cover" />
                            </div>
                        </div>
                    )}
                    <div className="flex-1">
                        <div className="mb-1 flex flex-wrap items-center gap-2">
                            {item.category && <span className="text-[10px] font-bold uppercase tracking-widest text-primary">{item.category}</span>}
                            {item.created_date && <span className="text-[10px] text-muted-foreground">• {item.created_date}</span>}
                        </div>
                        <h3 className="text-lg font-bold transition-colors group-hover:text-primary md:text-xl">{item.title}</h3>
                        <p className="mt-1 line-clamp-2 text-sm text-muted-foreground">{item.short_description}</p>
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

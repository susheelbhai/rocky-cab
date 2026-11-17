import { Link } from '@inertiajs/react';
import { Plus } from 'lucide-react';
import { type CardData } from './types';

interface ExpandableItemProps {
    item: CardData;
    href: string;
    index: number;
}

export default function ExpandableItem({ item, href, index }: ExpandableItemProps) {
    return (
        <Link href={href} className="group block cursor-pointer">
            <div className="border-b border-border py-8 transition-all md:py-10">
                <div className="flex items-start justify-between gap-4">
                    <div className="flex items-start gap-4 md:gap-6">
                        {item.display_img ? (
                            <div className="shrink-0">
                                <div className="h-14 w-14 overflow-hidden rounded-full ring-2 ring-primary/10 transition-all group-hover:ring-primary/40 md:h-16 md:w-16">
                                    <img src={item.display_img} alt={item.title} className="h-full w-full object-cover" />
                                </div>
                            </div>
                        ) : (
                            <div className="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-primary/5 ring-2 ring-primary/10 md:h-16 md:w-16">
                                <span className="text-lg font-black text-primary/40">{String(index + 1).padStart(2, '0')}</span>
                            </div>
                        )}
                        <div>
                            <div className="mb-1 flex flex-wrap items-center gap-2">
                                {item.category && <span className="text-[10px] font-bold uppercase tracking-widest text-primary">{item.category}</span>}
                                {item.created_date && <span className="text-[10px] text-muted-foreground">• {item.created_date}</span>}
                            </div>
                            <h3 className="text-xl font-bold transition-colors group-hover:text-primary md:text-2xl">{item.title}</h3>
                            <div className="mt-2 max-h-0 overflow-hidden text-sm leading-relaxed text-muted-foreground transition-all duration-500 group-hover:max-h-40 md:text-base">
                                <p className="pb-2">{item.short_description}</p>
                                <span className="inline-flex items-center gap-1 text-sm font-semibold text-primary">Read Article →</span>
                            </div>
                        </div>
                    </div>
                    <div className="shrink-0 pt-1">
                        <div className="flex h-8 w-8 items-center justify-center rounded-full border border-border transition-all group-hover:rotate-45 group-hover:border-primary group-hover:bg-primary group-hover:text-primary-foreground">
                            <Plus className="h-4 w-4" />
                        </div>
                    </div>
                </div>
            </div>
        </Link>
    );
}

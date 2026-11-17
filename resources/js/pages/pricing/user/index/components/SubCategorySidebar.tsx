import { Link } from '@inertiajs/react';
import { ChevronRight } from 'lucide-react';
import { type PricingSubCategory } from '../types';

export default function SubCategorySidebar({
    subCategories,
    description,
}: {
    subCategories: PricingSubCategory[];
    description: string | null;
}) {
    return (
        <aside className="w-full md:w-64 md:shrink-0">
            {description && (
                <div className="mb-4 rounded-div border border-border bg-card p-4 text-sm text-muted-foreground">{description}</div>
            )}
            <ul className="rounded-div border border-border bg-card">
                {subCategories.map((sub) => (
                    <li key={sub.id} className="border-b border-border last:border-b-0">
                        <Link
                            href={sub.url}
                            className={
                                'flex cursor-pointer items-center justify-between px-4 py-3 text-sm transition-colors ' +
                                (sub.is_active
                                    ? 'bg-primary/10 font-semibold text-primary'
                                    : 'text-foreground hover:bg-muted/50')
                            }
                        >
                            <span>{sub.title}</span>
                            {sub.is_active && <ChevronRight className="h-4 w-4" />}
                        </Link>
                    </li>
                ))}
            </ul>
        </aside>
    );
}

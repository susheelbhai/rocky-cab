import { Link } from '@inertiajs/react';
import { type PricingCategory } from '../types';

export default function CategoryTabs({ categories, activeSlug }: { categories: PricingCategory[]; activeSlug: string | null }) {
    return (
        <div className="flex flex-wrap justify-center gap-3">
            {categories.map((category) => {
                const isActive = category.slug === activeSlug;
                return (
                    <Link
                        key={category.id}
                        href={category.url}
                        className={
                            'cursor-pointer rounded-button px-5 py-2 text-sm font-medium transition-colors ' +
                            (isActive
                                ? 'bg-primary text-primary-foreground'
                                : 'bg-muted text-muted-foreground hover:bg-muted/70')
                        }
                    >
                        {category.title}
                    </Link>
                );
            })}
        </div>
    );
}

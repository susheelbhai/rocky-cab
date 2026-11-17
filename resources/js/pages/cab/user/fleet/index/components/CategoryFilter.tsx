import { Link } from '@inertiajs/react';
import { type CategoryOption } from './types';

type CategoryFilterProps = {
    categories: CategoryOption[];
    active: string | null;
};

const base = 'cursor-pointer rounded-button border px-4 py-2 text-sm font-medium transition-colors';
const activeClass = 'border-primary bg-primary text-primary-foreground';
const idleClass = 'border-border bg-card text-card-foreground hover:border-primary';

export default function CategoryFilter({ categories, active }: CategoryFilterProps) {
    return (
        <div className="mb-8 flex flex-wrap gap-2">
            <Link href={route('cab.fleet.index')} className={`${base} ${active ? idleClass : activeClass}`}>
                All
            </Link>
            {categories.map((category) => (
                <Link
                    key={category.value}
                    href={route('cab.fleet.index', { category: category.value })}
                    className={`${base} ${active === category.value ? activeClass : idleClass}`}
                >
                    {category.label}
                </Link>
            ))}
        </div>
    );
}

// Pricing Layout v2 — Category + sub-category pills stacked on top (no sidebar), full-width 3-column plan grid
import { Link } from '@inertiajs/react';
import { Container } from '@/components/ui/layout/container';
import CategoryTabs from '../components/CategoryTabs';
import PlanCard from '../components/PlanCard';
import { type PricingIndexPageProps } from '../types';

export default function PricingLayoutV2({ categories, subCategories, plans, active }: PricingIndexPageProps) {
    const activeSub = subCategories.find((s) => s.is_active) ?? null;

    return (
        <Container className="py-10">
            <CategoryTabs categories={categories} activeSlug={active.category_slug} />

            {subCategories.length > 0 && (
                <div className="mt-6 flex flex-wrap justify-center gap-2">
                    {subCategories.map((sub) => (
                        <Link
                            key={sub.id}
                            href={sub.url}
                            className={
                                'cursor-pointer rounded-button border px-4 py-2 text-sm font-medium transition-colors ' +
                                (sub.is_active
                                    ? 'border-primary bg-primary/10 text-primary'
                                    : 'border-border bg-card text-foreground hover:bg-muted/50')
                            }
                        >
                            {sub.title}
                        </Link>
                    ))}
                </div>
            )}

            <div className="mx-auto mt-8 max-w-2xl text-center">
                {active.sub_title && <h2 className="text-2xl font-bold text-foreground">{active.sub_title}</h2>}
                {activeSub?.short_description && (
                    <p className="mt-2 text-sm text-muted-foreground">{activeSub.short_description}</p>
                )}
            </div>

            {plans.length > 0 ? (
                <div className="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {plans.map((plan) => (
                        <PlanCard key={plan.id} plan={plan} />
                    ))}
                </div>
            ) : (
                <div className="mt-10 rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                    No plans available for this selection yet.
                </div>
            )}
        </Container>
    );
}

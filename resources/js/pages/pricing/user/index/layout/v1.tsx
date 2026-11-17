// Pricing Layout v1 — Category tabs on top, sub-category sidebar left, two-column plan card grid
import { Container } from '@/components/ui/layout/container';
import CategoryTabs from '../components/CategoryTabs';
import SubCategorySidebar from '../components/SubCategorySidebar';
import PlanCard from '../components/PlanCard';
import { type PricingIndexPageProps } from '../types';

export default function PricingLayoutV1({ categories, subCategories, plans, active }: PricingIndexPageProps) {
    const activeSub = subCategories.find((s) => s.is_active) ?? null;

    return (
        <Container className="py-10">
            <CategoryTabs categories={categories} activeSlug={active.category_slug} />

            <div className="mt-8 flex flex-col gap-8 md:flex-row">
                <SubCategorySidebar subCategories={subCategories} description={activeSub?.short_description ?? null} />

                <div className="flex-1">
                    {active.sub_title && <h2 className="mb-6 text-2xl font-bold text-foreground">{active.sub_title}</h2>}

                    {plans.length > 0 ? (
                        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            {plans.map((plan) => (
                                <PlanCard key={plan.id} plan={plan} />
                            ))}
                        </div>
                    ) : (
                        <div className="rounded-div border border-border bg-card p-8 text-center text-muted-foreground">
                            No plans available for this selection yet.
                        </div>
                    )}
                </div>
            </div>
        </Container>
    );
}

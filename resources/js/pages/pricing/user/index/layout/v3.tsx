// Pricing Layout v3 — Sidebar left, plans as full-width horizontal rows (price left, features center, CTA right)
import { Link } from '@inertiajs/react';
import { Check } from 'lucide-react';
import { Container } from '@/components/ui/layout/container';
import CategoryTabs from '../components/CategoryTabs';
import SubCategorySidebar from '../components/SubCategorySidebar';
import { type PricingIndexPageProps } from '../types';

export default function PricingLayoutV3({ categories, subCategories, plans, active }: PricingIndexPageProps) {
    const activeSub = subCategories.find((s) => s.is_active) ?? null;

    return (
        <Container className="py-10">
            <CategoryTabs categories={categories} activeSlug={active.category_slug} />

            <div className="mt-8 flex flex-col gap-8 md:flex-row">
                <SubCategorySidebar subCategories={subCategories} description={activeSub?.short_description ?? null} />

                <div className="flex-1">
                    {active.sub_title && <h2 className="mb-6 text-2xl font-bold text-foreground">{active.sub_title}</h2>}

                    {plans.length > 0 ? (
                        <div className="space-y-4">
                            {plans.map((plan) => {
                                const popular = plan.is_popular === 1;
                                return (
                                    <div
                                        key={plan.id}
                                        className={
                                            'flex flex-col gap-4 rounded-div border p-6 md:flex-row md:items-center ' +
                                            (popular ? 'border-primary bg-primary/5' : 'border-border bg-card')
                                        }
                                    >
                                        <div className="md:w-56 md:shrink-0">
                                            <div className="flex items-center gap-2">
                                                <span className="text-lg font-semibold text-foreground">{plan.title}</span>
                                                {popular && (
                                                    <span className="rounded-button bg-warning px-2 py-0.5 text-xs font-semibold text-warning-foreground">
                                                        ⭐ Popular
                                                    </span>
                                                )}
                                            </div>
                                            {plan.description && (
                                                <div className="mt-1 text-sm text-muted-foreground">{plan.description}</div>
                                            )}
                                            <div className="mt-3 flex items-end gap-2">
                                                {plan.old_price && (
                                                    <span className="text-sm text-muted-foreground line-through">₹{plan.old_price}</span>
                                                )}
                                                <span className="text-2xl font-bold text-foreground">₹{plan.price}</span>
                                                {plan.price_suffix && (
                                                    <span className="text-sm text-muted-foreground">{plan.price_suffix}</span>
                                                )}
                                            </div>
                                        </div>

                                        <ul className="grid flex-1 gap-2 sm:grid-cols-2">
                                            {plan.features.map((feature, i) => (
                                                <li key={i} className="flex items-center gap-2 text-sm text-foreground">
                                                    <Check className="h-4 w-4 shrink-0 text-primary" />
                                                    <span>{feature}</span>
                                                </li>
                                            ))}
                                        </ul>

                                        <div className="md:w-40 md:shrink-0">
                                            <Link
                                                href={plan.checkout_url}
                                                className="block cursor-pointer rounded-button bg-primary px-4 py-2 text-center text-sm font-medium text-primary-foreground transition-colors hover:bg-primary/90"
                                            >
                                                {plan.button_text}
                                            </Link>
                                        </div>
                                    </div>
                                );
                            })}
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

import { Link } from '@inertiajs/react';
import { Check } from 'lucide-react';
import { type PricingPlan } from '../types';

export default function PlanCard({ plan }: { plan: PricingPlan }) {
    const popular = plan.is_popular === 1;

    return (
        <div
            className={
                'relative flex flex-col rounded-div border p-6 ' +
                (popular ? 'border-primary bg-primary text-primary-foreground' : 'border-border bg-card text-card-foreground')
            }
        >
            {popular && (
                <span className="absolute -top-3 left-1/2 -translate-x-1/2 rounded-button bg-warning px-3 py-1 text-xs font-semibold text-warning-foreground">
                    ⭐ Most Popular
                </span>
            )}

            <div className="text-lg font-semibold">{plan.title}</div>
            {plan.description && (
                <div className={'mt-1 text-sm ' + (popular ? 'text-primary-foreground/80' : 'text-muted-foreground')}>
                    {plan.description}
                </div>
            )}

            <div className="mt-4 flex items-end gap-2">
                {plan.old_price && (
                    <span className={'text-sm line-through ' + (popular ? 'text-primary-foreground/70' : 'text-muted-foreground')}>
                        ₹{plan.old_price}
                    </span>
                )}
                <span className="text-3xl font-bold">₹{plan.price}</span>
                {plan.price_suffix && (
                    <span className={'text-sm ' + (popular ? 'text-primary-foreground/80' : 'text-muted-foreground')}>
                        {plan.price_suffix}
                    </span>
                )}
            </div>

            <ul className="mt-5 flex-1 space-y-2">
                {plan.features.map((feature, i) => (
                    <li key={i} className="flex items-center gap-2 text-sm">
                        <Check className="h-4 w-4 shrink-0" />
                        <span>{feature}</span>
                    </li>
                ))}
            </ul>

            <Link
                href={plan.checkout_url}
                className={
                    'mt-6 cursor-pointer rounded-button px-4 py-2 text-center text-sm font-medium transition-colors ' +
                    (popular
                        ? 'bg-primary-foreground text-primary hover:bg-primary-foreground/90'
                        : 'bg-primary text-primary-foreground hover:bg-primary/90')
                }
            >
                {plan.button_text}
            </Link>
        </div>
    );
}

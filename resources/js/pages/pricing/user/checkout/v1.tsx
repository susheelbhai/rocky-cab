// Pricing Checkout v1 — Order summary (narrow left) + billing form (wide right), single card
import { usePage } from '@inertiajs/react';
import { Check, ShieldCheck } from 'lucide-react';
import { FormContainer } from '@/components/form/container/form-container';
import { InputDiv } from '@/components/form/container/input-div';
import { Container } from '@/components/ui/layout/container';
import AppLayout from '@/layouts/user/app-layout';
import { useFormHandler } from '@/lib/use-form-handler';

interface CheckoutPlan {
    id: number;
    title: string;
    description: string | null;
    old_price: string | null;
    old_price_display: string | null;
    price: string;
    price_display: string;
    price_suffix: string | null;
    category_title: string | null;
    sub_category_title: string | null;
    features: string[];
    submit_url: string;
}

interface CheckoutPageProps {
    data: CheckoutPlan;
}

type FormType = {
    name: string;
    email: string;
    phone: string;
    company: string;
    address: string;
    city: string;
    state: string;
    pin_code: string;
    notes: string;
};

export default function CheckoutV1() {
    const { data } = usePage().props as unknown as CheckoutPageProps;

    const initialValues: FormType = {
        name: '',
        email: '',
        phone: '',
        company: '',
        address: '',
        city: '',
        state: '',
        pin_code: '',
        notes: '',
    };

    const { submit, inputDivData, processing } = useFormHandler<FormType>({
        url: data.submit_url,
        initialValues,
        method: 'POST',
    });

    const breadcrumb = [data.category_title, data.sub_category_title].filter(Boolean).join(' › ');
    const priceLabel = `${data.price_display}${data.price_suffix ? ' ' + data.price_suffix : ''}`;

    return (
        <AppLayout title={`Checkout — ${data.title}`}>
            <div className="min-h-screen bg-muted text-foreground">
                <Container className="py-12">
                    <h1 className="text-center text-2xl font-bold md:text-3xl">Complete Your Order for {data.title}</h1>
                    <div className="mt-1 text-center text-sm text-muted-foreground">Fill in your billing details to proceed to payment.</div>

                    <div className="mt-8 grid items-start gap-8 md:grid-cols-5">
                        {/* Order Summary — narrow left */}
                        <div className="rounded-div border border-border bg-card p-6 shadow-sm md:col-span-2">
                            <div className="text-lg font-semibold">Order Summary</div>
                            {breadcrumb && (
                                <div className="mt-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">{breadcrumb}</div>
                            )}
                            <div className="mt-2 text-xl font-bold">{data.title}</div>

                            <ul className="mt-4 space-y-2 border-t border-border pt-4">
                                {data.features.map((feature, i) => (
                                    <li key={i} className="flex items-center gap-2 text-sm text-muted-foreground">
                                        <Check className="h-4 w-4 shrink-0 text-primary" />
                                        <span>{feature}</span>
                                    </li>
                                ))}
                            </ul>

                            <div className="mt-6 flex items-end justify-end gap-2 border-t border-border pt-4">
                                {data.old_price_display && (
                                    <span className="text-sm text-muted-foreground line-through">{data.old_price_display}</span>
                                )}
                                <span className="text-2xl font-bold text-primary">{priceLabel}</span>
                            </div>
                            <div className="mt-1 text-right text-xs text-muted-foreground">Total</div>

                            <div className="mt-4 flex items-center gap-2 rounded-div bg-muted px-3 py-2 text-xs text-muted-foreground">
                                <ShieldCheck className="h-4 w-4" />
                                <span>Secure checkout. Your data is safe with us.</span>
                            </div>
                        </div>

                        {/* Billing Information — wide right */}
                        <div className="rounded-div border border-border bg-card p-6 shadow-sm md:col-span-3">
                            <div className="mb-4 text-lg font-semibold">Billing Information</div>
                            <FormContainer
                                onSubmit={submit}
                                processing={processing}
                                className="space-y-4 p-0"
                                buttonLabel={`Make Payment — ${priceLabel}`}
                            >
                                <div className="grid gap-4 md:grid-cols-2">
                                    <InputDiv type="text" label="Full Name" name="name" placeholder="John Doe" inputDivData={inputDivData} required />
                                    <InputDiv type="email" label="Email Address" name="email" placeholder="john@example.com" inputDivData={inputDivData} required />
                                </div>

                                <div className="grid gap-4 md:grid-cols-2">
                                    <InputDiv type="tel" label="Phone Number" name="phone" placeholder="+91 98765 43210" inputDivData={inputDivData} required />
                                    <InputDiv type="text" label="Company / Organisation" name="company" placeholder="Acme Inc. (optional)" inputDivData={inputDivData} />
                                </div>

                                <InputDiv type="textarea" label="Address" name="address" placeholder="Street address" rows={2} inputDivData={inputDivData} />

                                <div className="grid gap-4 md:grid-cols-3">
                                    <InputDiv type="text" label="City" name="city" placeholder="Mumbai" inputDivData={inputDivData} />
                                    <InputDiv type="text" label="State" name="state" placeholder="Maharashtra" inputDivData={inputDivData} />
                                    <InputDiv type="text" label="PIN Code" name="pin_code" placeholder="400001" inputDivData={inputDivData} />
                                </div>

                                <InputDiv type="textarea" label="Additional Notes" name="notes" placeholder="Any specific requirements or questions..." rows={3} inputDivData={inputDivData} />
                            </FormContainer>

                            <div className="mt-3 text-center text-xs text-muted-foreground">
                                By clicking "Make Payment" you agree to our <span className="text-primary underline">Terms &amp; Conditions</span>.
                            </div>
                        </div>
                    </div>
                </Container>
            </div>
        </AppLayout>
    );
}

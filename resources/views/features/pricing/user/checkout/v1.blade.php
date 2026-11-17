{{-- Pricing Checkout v1 — Order summary (narrow left) + billing form (wide right), single card --}}
@php
    $breadcrumb = trim(($data->category_title ?? '').' › '.($data->sub_category_title ?? ''), ' ›');
    $oldPriceDisplay = $data->old_price ? '₹'.number_format((float) $data->old_price) : null;
    $priceLabel = '₹'.number_format((float) $data->price).($data->price_suffix ? ' '.$data->price_suffix : '');
@endphp

<div class="min-h-screen bg-muted text-foreground">
    <x-container class="py-12">
        <h1 class="text-center text-2xl font-bold md:text-3xl">Complete Your Order for {{ $data->title }}</h1>
        <div class="mt-1 text-center text-sm text-muted-foreground">Fill in your billing details to proceed to payment.</div>

        <div class="mt-8 grid items-start gap-8 md:grid-cols-5">
            {{-- Order Summary — narrow left --}}
            <div class="rounded-div border border-border bg-card p-6 shadow-sm md:col-span-2">
                <div class="text-lg font-semibold">Order Summary</div>
                @if ($breadcrumb)
                    <div class="mt-2 text-xs font-semibold tracking-wide text-muted-foreground uppercase">{{ $breadcrumb }}</div>
                @endif
                <div class="mt-2 text-xl font-bold">{{ $data->title }}</div>

                <ul class="mt-4 space-y-2 border-t border-border pt-4">
                    @foreach ($data->features as $feature)
                        <li class="flex items-center gap-2 text-sm text-muted-foreground">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            <span>{{ $feature }}</span>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-6 flex items-end justify-end gap-2 border-t border-border pt-4">
                    @if ($oldPriceDisplay)
                        <span class="text-sm text-muted-foreground line-through">{{ $oldPriceDisplay }}</span>
                    @endif
                    <span class="text-2xl font-bold text-primary">{{ $priceLabel }}</span>
                </div>
                <div class="mt-1 text-right text-xs text-muted-foreground">Total</div>

                <div class="mt-4 flex items-center gap-2 rounded-div bg-muted px-3 py-2 text-xs text-muted-foreground">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/></svg>
                    <span>Secure checkout. Your data is safe with us.</span>
                </div>
            </div>

            {{-- Billing Information — wide right --}}
            <div class="rounded-div border border-border bg-card p-6 shadow-sm md:col-span-3">
                <div class="mb-4 text-lg font-semibold">Billing Information</div>

                <form method="POST" action="{{ route('pricing.checkout.store', $data->id) }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-12 gap-4">
                        <x-form.element.input1 name="name" label="Full Name" type="text" placeholder="John Doe" required="required" div="2" />
                        <x-form.element.input1 name="email" label="Email Address" type="email" placeholder="john@example.com" required="required" div="2" />
                        <x-form.element.input1 name="phone" label="Phone Number" type="tel" placeholder="+91 98765 43210" required="required" div="2" />
                        <x-form.element.input1 name="company" label="Company / Organisation" type="text" placeholder="Acme Inc. (optional)" div="2" />
                        <x-form.element.input1 name="address" label="Address" type="textarea" placeholder="Street address" rows="2" div="1" />
                    </div>

                    <div class="grid grid-cols-3 gap-4">
                        <x-form.element.input1 name="city" label="City" type="text" placeholder="Mumbai" div="1" />
                        <x-form.element.input1 name="state" label="State" type="text" placeholder="Maharashtra" div="1" />
                        <x-form.element.input1 name="pin_code" label="PIN Code" type="text" placeholder="400001" div="1" />
                    </div>

                    <div class="grid grid-cols-12 gap-4">
                        <x-form.element.input1 name="notes" label="Additional Notes" type="textarea" placeholder="Any specific requirements or questions..." rows="3" div="1" />
                    </div>

                    <x-form.validation-error />

                    <button type="submit" class="mt-2 w-full cursor-pointer rounded-button bg-primary px-6 py-2.5 text-sm font-semibold text-primary-foreground hover:bg-primary/90">
                        Make Payment — {{ $priceLabel }}
                    </button>
                </form>

                <div class="mt-3 text-center text-xs text-muted-foreground">
                    By clicking "Make Payment" you agree to our <span class="text-primary underline">Terms &amp; Conditions</span>.
                </div>
            </div>
        </div>
    </x-container>
</div>

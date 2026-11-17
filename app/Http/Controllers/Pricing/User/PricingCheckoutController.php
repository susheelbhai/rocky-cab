<?php

namespace App\Http\Controllers\Pricing\User;

use App\Events\Pricing\PricingOrderPlaced;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pricing\PricingCheckoutRequest;
use App\Models\Pricing\PricingOrder;
use App\Models\Pricing\PricingPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;

class PricingCheckoutController extends Controller
{
    /**
     * Show the checkout page for a single plan.
     */
    public function show($id)
    {
        $plan = PricingPlan::with('subCategory.category')
            ->whereIsActive(1)
            ->findOrFail($id);

        $data = [
            'id' => $plan->id,
            'title' => $plan->title,
            'description' => $plan->description,
            'old_price' => $plan->old_price,
            'old_price_display' => $plan->old_price ? '₹'.number_format((float) $plan->old_price) : null,
            'price' => $plan->price,
            'price_display' => '₹'.number_format((float) $plan->price),
            'price_suffix' => $plan->price_suffix,
            'category_title' => $plan->subCategory?->category?->title,
            'sub_category_title' => $plan->subCategory?->title,
            'features' => $plan->features ?? [],
            'submit_url' => route('pricing.checkout.store', $plan->id),
        ];

        $this->seo(
            title: "Checkout — {$plan->title}",
            description: 'Complete your order and proceed to payment.',
            canonical: route('pricing.checkout', $plan->id),
        );
        $this->breadcrumbs([
            ['title' => 'Pricing', 'href' => route('pricing')],
            ['title' => 'Checkout'],
        ]);

        return $this->render('pricing/user/checkout', compact('data'));
    }

    /**
     * Store the billing details as a pricing order and notify admin.
     */
    public function store(PricingCheckoutRequest $request, $id): RedirectResponse|JsonResponse
    {
        $plan = PricingPlan::with('subCategory.category')->whereIsActive(1)->findOrFail($id);

        $order = new PricingOrder;
        $order->pricing_plan_id = $plan->id;
        $order->plan_title = $plan->title;
        $order->sub_category_title = $plan->subCategory?->title;
        $order->category_title = $plan->subCategory?->category?->title;
        $order->price = $plan->price;
        $order->price_suffix = $plan->price_suffix;
        $order->name = $request->name;
        $order->email = $request->email;
        $order->phone = $request->phone;
        $order->company = $request->company;
        $order->address = $request->address;
        $order->city = $request->city;
        $order->state = $request->state;
        $order->pin_code = $request->pin_code;
        $order->notes = $request->notes;
        $order->status = 'pending';
        $order->save();

        event(new PricingOrderPlaced($order));

        return $this->respond('pricing', 'Thank you! Your order has been received. Our team will contact you shortly.');
    }
}

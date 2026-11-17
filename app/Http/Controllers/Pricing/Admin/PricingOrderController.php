<?php

namespace App\Http\Controllers\Pricing\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pricing\PricingOrder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PricingOrderController extends Controller
{
    public function index()
    {
        $data = PricingOrder::latest('id')->paginate(15)->through(fn ($order) => [
            'id' => $order->id,
            'name' => $order->name,
            'email' => $order->email,
            'phone' => $order->phone,
            'plan_title' => $order->plan_title,
            'price' => '₹'.number_format((float) $order->price).($order->price_suffix ? ' '.$order->price_suffix : ''),
            'status' => $order->status,
            'created_date' => $order->created_date,
        ]);

        $this->seo(title: 'Pricing Orders — Admin');
        $this->breadcrumbs([['title' => 'Pricing Orders']]);

        return $this->render('pricing/admin/order/index', compact('data'));
    }

    public function show($id)
    {
        $order = PricingOrder::findOrFail($id);

        $data = [
            'id' => $order->id,
            'name' => $order->name,
            'email' => $order->email,
            'phone' => $order->phone,
            'company' => $order->company,
            'address' => $order->address,
            'city' => $order->city,
            'state' => $order->state,
            'pin_code' => $order->pin_code,
            'notes' => $order->notes,
            'category_title' => $order->category_title,
            'sub_category_title' => $order->sub_category_title,
            'plan_title' => $order->plan_title,
            'price' => '₹'.number_format((float) $order->price).($order->price_suffix ? ' '.$order->price_suffix : ''),
            'status' => $order->status,
            'created_date_time' => $order->created_date_time,
            'statuses' => ['pending', 'contacted', 'completed', 'cancelled'],
        ];

        $this->seo(title: "Pricing Order #{$order->id} — Admin");
        $this->breadcrumbs([['title' => 'Pricing Orders', 'href' => route('admin.pricing-order.index')], ['title' => "Order #{$order->id}"]]);

        return $this->render('pricing/admin/order/show', compact('data'));
    }

    public function updateStatus(Request $request, $id): RedirectResponse|JsonResponse
    {
        $request->validate([
            'status' => 'required|in:pending,contacted,completed,cancelled',
        ]);

        $order = PricingOrder::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return $this->respond('back', 'Order status updated successfully');
    }

    public function destroy(PricingOrder $pricingOrder): RedirectResponse|JsonResponse
    {
        $pricingOrder->delete();

        return $this->respond('admin.pricing-order.index', 'Pricing order deleted successfully');
    }
}

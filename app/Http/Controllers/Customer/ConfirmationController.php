<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ConfirmationController extends Controller
{
    public function __invoke(): Response|RedirectResponse
    {
        $orderNumber = session('confirmed_order_number');

        if (!$orderNumber) {
            return redirect()->route('menu');
        }

        $order = Order::with('items.extras')
            ->where('number', $orderNumber)
            ->first();

        if (!$order) {
            return redirect()->route('menu');
        }

        return Inertia::render('esp/customer/Confirmation', [
            'order' => [
                'number' => $order->number,
                'customerName' => $order->customer_name,
                'phone' => $order->phone,
                'notes' => $order->notes,
                'service' => $order->service,
                'tableNumber' => $order->table_number,
                'address' => $order->address,
                'subtotal' => (float) $order->subtotal,
                'shippingCost' => (float) $order->shipping_cost,
                'total' => (float) $order->total,
                'items' => $order->items->map(fn ($item) => [
                    'id' => $item->id,
                    'product' => [
                        'id' => $item->product_id,
                        'name' => $item->product_name,
                    ],
                    'variant' => [
                        'name' => $item->variant_name,
                    ],
                    'quantity' => $item->quantity,
                    'unitPrice' => (float) $item->unit_price,
                    'extras' => $item->extras->map(fn ($extra) => [
                        'id' => $extra->id,
                        'name' => $extra->extra_name,
                        'price' => (float) $extra->extra_price,
                    ])->values(),
                ])->values(),
            ],
        ]);
    }
}

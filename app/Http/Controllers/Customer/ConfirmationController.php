<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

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

    public function ticket()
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

        $logoPath = public_path('images/logo-esp.png');

        $logo = file_exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        $estimatedLines = 18;

        foreach ($order->items as $item) {
            $estimatedLines += 3
                + ceil(mb_strlen($item->product_name) / 30)
                + ceil(mb_strlen($item->variant_name) / 36);

            foreach ($item->extras as $extra) {
                $estimatedLines += 1 + ceil(mb_strlen($extra->extra_name) / 34);
            }
        }

        $height = max(360, 140 + ($estimatedLines * 11));

        return Pdf::loadView('esp.customer.ticket', [
            'order' => $order,
            'logo' => $logo,
        ])
            ->setPaper([0, 0, 226.77, $height])
            ->stream('ticket-' . $order->number . '.pdf');
    }
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Inertia\Inertia;
use Inertia\Response;

class AccountController extends Controller
{
    public function __invoke(): Response
    {
        $orders = auth()->check()
            ? Order::with('items.extras')
                ->where('user_id', auth()->id())
                ->latest()
                ->get()
                ->map(fn ($order) => [
                    'id' => $order->id,
                    'number' => $order->number,
                    'service' => $order->service,
                    'status' => $order->status,
                    'total' => (float) $order->total,
                    'createdAt' => $order->created_at->format('d/m/Y H:i'),
                    'items' => $order->items->map(fn ($item) => [
                        'id' => $item->id,
                        'name' => $item->product_name,
                        'variant' => $item->variant_name,
                        'quantity' => $item->quantity,
                        'extras' => $item->extras->pluck('extra_name'),
                    ]),
                ])
            : collect();

        return Inertia::render('esp/customer/Account', [
            'orders' => $orders,
        ]);
    }
}

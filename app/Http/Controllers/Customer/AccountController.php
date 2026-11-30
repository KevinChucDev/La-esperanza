<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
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

    public function ticket(Order $order)
    {
        $order = Order::with('items.extras')
            ->where('user_id', auth()->id())
            ->findOrFail($order->id);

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

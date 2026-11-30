<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class SalesController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in([
                'pending',
                'preparing',
                'ready',
                'completed',
                'cancelled',
            ])],
            'date' => ['nullable', 'date'],
        ]);

        $orders = Order::query()
            ->with(['items.extras'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('number', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) =>
                $query->where('status', $status)
            )
            ->when($filters['date'] ?? null, function ($query, $date) {
                $start = \Carbon\Carbon::parse($date)->startOfDay()->utc();
                $end = \Carbon\Carbon::parse($date)->addDay()->startOfDay()->utc();

                $query->where('created_at', '>=', $start)
                    ->where('created_at', '<', $end);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Order $order) => [
                'id' => $order->id,
                'number' => $order->number,
                'customer_name' => $order->customer_name,
                'phone' => $order->phone,
                'service' => $order->service,
                'table_number' => $order->table_number,
                'address' => $order->address,
                'notes' => $order->notes,
                'subtotal' => (float) $order->subtotal,
                'shipping_cost' => (float) $order->shipping_cost,
                'total' => (float) $order->total,
                'status' => $order->status,
                'created_at' => $order->created_at->format('d/m/Y H:i'),
                'items' => $order->items->map(fn ($item) => [
                    'id' => $item->id,
                    'product_name' => $item->product_name,
                    'variant_name' => $item->variant_name,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                    'line_total' => (float) $item->line_total,
                    'extras' => $item->extras->map(fn ($extra) => [
                        'id' => $extra->id,
                        'name' => $extra->extra_name,
                        'price' => (float) $extra->extra_price,
                    ]),
                ]),
            ]);

        $todayStart = now()->startOfDay()->utc();
        $tomorrowStart = now()->addDay()->startOfDay()->utc();

        $todayOrders = Order::where('created_at', '>=', $todayStart)
            ->where('created_at', '<', $tomorrowStart);

        return Inertia::render('esp/admin/Sales', [
            'orders' => $orders,
            'summary' => [
                'income' => (float) (clone $todayOrders)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total'),
                'count' => (clone $todayOrders)->count(),
                'pending' => (clone $todayOrders)
                    ->where('status', 'pending')
                    ->count(),
                'completed' => (clone $todayOrders)
                    ->where('status', 'completed')
                    ->count(),
            ],
            'filters' => [
                'search' => $filters['search'] ?? '',
                'status' => $filters['status'] ?? '',
                'date' => $filters['date'] ?? '',
            ],
        ]);
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'preparing',
                    'ready',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        $order->update([
            'status' => $data['status'],
        ]);

        return back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
}

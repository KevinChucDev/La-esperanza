<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(): Response
    {
        $today = now()->startOfDay();

        $todayStart = $today->copy()->utc();
        $tomorrowStart = $today->copy()->addDay()->utc();

        $weekStart = $today->copy()->subDays(6);
        $monthStart = $today->copy()->startOfMonth();

        $activeOrders = Order::where('status', '!=', 'cancelled');

        $todayOrders = (clone $activeOrders)
            ->where('created_at', '>=', $todayStart)
            ->where('created_at', '<', $tomorrowStart)
            ->get();

        $weekOrders = (clone $activeOrders)
            ->where('created_at', '>=', $weekStart->copy()->utc())
            ->where('created_at', '<', $tomorrowStart)
            ->get();

        $monthOrders = (clone $activeOrders)
            ->where('created_at', '>=', $monthStart->copy()->utc())
            ->where('created_at', '<', $tomorrowStart)
            ->get();

        $chartData = (clone $activeOrders)
            ->where('created_at', '>=', $weekStart->copy()->utc())
            ->where('created_at', '<', $tomorrowStart)
            ->get(['total', 'created_at'])
            ->groupBy(fn ($order) => $order->created_at
                ->setTimezone(config('app.timezone'))
                ->toDateString()
            );

        $salesChart = collect(range(0, 6))->map(function ($day) use ($today, $chartData) {
            $date = $today->copy()->subDays(6 - $day);
            $orders = $chartData->get($date->toDateString(), collect());

            return [
                'date' => $date->format('d/m'),
                'label' => $date->translatedFormat('D'),
                'total' => (float) $orders->sum('total'),
            ];
        });

        $productsSold = OrderItem::whereHas('order', function ($query) {
            $query->where('status', '!=', 'cancelled');
        })->sum('quantity');

        $lowStockProducts = Product::where('stock', '<=', 6)
            ->orderBy('stock')
            ->take(5)
            ->get(['id', 'name', 'stock', 'image']);

        $latestOrders = Order::latest()
            ->take(3)
            ->get([
                'id',
                'number',
                'customer_name',
                'service',
                'total',
                'status',
                'created_at',
            ]);

        return Inertia::render('esp/admin/Dashboard', [
            'stats' => [
                'today' => [
                    'sales' => (float) $todayOrders->sum('total'),
                    'orders' => $todayOrders->count(),
                ],
                'week' => [
                    'sales' => (float) $weekOrders->sum('total'),
                    'orders' => $weekOrders->count(),
                ],
                'month' => [
                    'sales' => (float) $monthOrders->sum('total'),
                    'orders' => $monthOrders->count(),
                ],
                'productsSold' => (int) $productsSold,
            ],
            'salesChart' => $salesChart,
            'lowStockProducts' => $lowStockProducts,
            'latestOrders' => $latestOrders,
        ]);
    }
}

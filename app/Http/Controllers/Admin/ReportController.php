<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function index(Request $request): Response
    {
        $filters = $request->validate([
            'period' => ['nullable', Rule::in(['week', 'month', 'year'])],
        ]);

        $period = $filters['period'] ?? 'week';

        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $periodStart = match ($period) {
            'month' => $today->copy()->subDays(29),
            'year' => $today->copy()->startOfMonth()->subMonths(11),
            default => $today->copy()->subDays(6),
        };

        $todayStartUtc = $today->copy()->utc();
        $tomorrowUtc = $tomorrow->copy()->utc();

        $periodStartUtc = $periodStart->copy()->utc();

        // Generar los intervalos de la gráfica.
        $buckets = [];

        if ($period === 'year') {
            for ($i = 0; $i < 12; $i++) {
                $start = $periodStart->copy()->addMonths($i);
                $end = $start->copy()->addMonth();

                $buckets[] = [
                    'label' => $start->translatedFormat('M Y'),
                    'start' => $start->copy()->utc(),
                    'end' => $end->copy()->utc(),
                ];
            }
        } else {
            $days = $period === 'month' ? 30 : 7;

            for ($i = 0; $i < $days; $i++) {
                $start = $periodStart->copy()->addDays($i);
                $end = $start->copy()->addDay();

                $buckets[] = [
                    'label' => $start->format('d/m'),
                    'start' => $start->copy()->utc(),
                    'end' => $end->copy()->utc(),
                ];
            }
        }

        $trend = collect($buckets)->map(function ($bucket) {
            $summary = $this->getSummary(
                $bucket['start'],
                $bucket['end']
            );

            return [
                'label' => $bucket['label'],
                'orders' => $summary['orders'],
                'income' => $summary['income'],
            ];
        })->values();

        // Indicadores principales.
        $summary = [
            'today' => $this->getSummary(
                $todayStartUtc,
                $tomorrowUtc
            ),

            'week' => $this->getSummary(
                $today->copy()->startOfWeek()->utc(),
                $today->copy()->startOfWeek()->addWeek()->utc()
            ),

            'month' => $this->getSummary(
                $today->copy()->startOfMonth()->utc(),
                $today->copy()->startOfMonth()->addMonth()->utc()
            ),

            'range' => $this->getSummary(
                $periodStartUtc,
                $tomorrowUtc
            ),
        ];

        // Ventas por modalidad.
        $services = Order::query()
            ->selectRaw('service, COUNT(*) as orders, SUM(total) as income')
            ->where('created_at', '>=', $periodStartUtc)
            ->where('created_at', '<', $tomorrowUtc)
            ->where('status', '!=', 'cancelled')
            ->groupBy('service')
            ->get()
            ->map(fn ($item) => [
                'service' => $item->service,
                'orders' => (int) $item->orders,
                'income' => (float) $item->income,
            ])
            ->values();

        // Cinco productos más vendidos.
        $topProducts = OrderItem::query()
            ->selectRaw('product_name, SUM(quantity) as quantity, SUM(line_total) as income')
            ->whereHas('order', function ($query) use ($periodStartUtc, $tomorrowUtc) {
                $query
                    ->where('created_at', '>=', $periodStartUtc)
                    ->where('created_at', '<', $tomorrowUtc)
                    ->where('status', '!=', 'cancelled');
            })
            ->groupBy('product_name')
            ->orderByDesc('quantity')
            ->limit(5)
            ->get()
            ->map(fn ($item) => [
                'name' => $item->product_name,
                'quantity' => (int) $item->quantity,
                'income' => (float) $item->income,
            ])
            ->values();

        return Inertia::render('esp/admin/Reports', [
            'summary' => $summary,
            'trend' => $trend,
            'services' => $services,
            'topProducts' => $topProducts,
            'period' => $period,
        ]);
    }

    private function getSummary(
        CarbonInterface $start,
        CarbonInterface $end
    ): array {
        $orders = Order::query()
            ->where('created_at', '>=', $start)
            ->where('created_at', '<', $end)
            ->where('status', '!=', 'cancelled');

        return [
            'orders' => (clone $orders)->count(),
            'income' => (float) (clone $orders)->sum('total'),
            'average' => (float) (clone $orders)->avg('total'),
        ];
    }
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'phone' => ['nullable', 'required_unless:service,dine_in', 'string', 'max:20'],
            'service' => ['required', 'in:dine_in,pickup,delivery'],
            'table_number' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'required_if:service,delivery', 'string'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.variant_id' => ['required', 'integer', 'exists:product_variants,id'],
            'items.*.extra_ids' => [
                'nullable',
                'array',
                function ($attribute, $value, $fail) {
                    if (count($value) !== count(array_unique($value))) {
                        $fail('No puedes agregar el mismo extra más de una vez al mismo producto.');
                    }
                },
            ],
            'items.*.extra_ids.*' => ['integer', 'exists:extras,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        // Utilizar el nombre de la cuenta cuando existe una sesión.
        $data['customer_name'] = $request->user()?->name ?? $data['customer_name'];

        $order = DB::transaction(function () use ($data, $request) {
            $quantities = collect($data['items'])
                ->groupBy('product_id')
                ->map(fn ($items) => $items->sum('quantity'));

            $products = Product::whereIn('id', $quantities->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== $quantities->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Uno de los productos ya no está disponible.',
                ]);
            }

            foreach ($quantities as $productId => $quantity) {
                if ($products[$productId]->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "No hay suficientes existencias de {$products[$productId]->name}.",
                    ]);
                }
            }

            $preparedItems = [];
            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']];

                $variant = ProductVariant::where('id', $item['variant_id'])
                    ->where('product_id', $product->id)
                    ->first();

                if (!$variant) {
                    throw ValidationException::withMessages([
                        'items' => "La variante seleccionada para {$product->name} no es válida.",
                    ]);
                }

                $extraIds = $item['extra_ids'] ?? [];

                $extras = $product->extras()
                    ->whereIn('extras.id', $extraIds)
                    ->get();

                if ($extras->count() !== count($extraIds)) {
                    throw ValidationException::withMessages([
                        'items' => "Uno de los extras seleccionados para {$product->name} no está disponible.",
                    ]);
                }

                $extrasTotal = $extras->sum(fn ($extra) => (float) $extra->price);

                $unitPrice = (float) $product->price
                    + (float) $variant->delta
                    + $extrasTotal;

                $lineTotal = $unitPrice * $item['quantity'];

                $preparedItems[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'extras' => $extras,
                    'quantity' => $item['quantity'],
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                $subtotal += $lineTotal;
            }

            foreach ($quantities as $productId => $quantity) {
                $products[$productId]->decrement('stock', $quantity);
            }

            $shippingCost = $data['service'] === 'delivery' ? 30 : 0;

            $order = Order::create([
                'number' => 'ESP-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
                'user_id' => $request->user()?->id,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'] ?? null,
                'service' => $data['service'],
                'table_number' => $data['table_number'] ?? null,
                'address' => $data['address'] ?? null,
                'notes' => $data['notes'] ?? null,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $subtotal + $shippingCost,
                'status' => 'pending',
            ]);

            foreach ($preparedItems as $item) {
                $orderItem = $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'variant_name' => $item['variant']->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);

                $orderItem->extras()->createMany(
                    $item['extras']->map(fn ($extra) => [
                        'extra_name' => $extra->name,
                        'extra_price' => $extra->price,
                    ])->all()
                );
            }

            return $order;
        }, 3);

        session()->put('confirmed_order_number', $order->number);

        return redirect()->route('confirmacion');
    }
}

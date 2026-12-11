<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Extra;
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

        $data['customer_name'] = $request->user()?->name ?? $data['customer_name'];

        $order = DB::transaction(function () use ($data, $request) {
            $productIds = collect($data['items'])
                ->pluck('product_id')
                ->unique();

            $products = Product::whereIn('id', $productIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $variantIds = collect($data['items'])
                ->pluck('variant_id')
                ->unique();

            $variants = ProductVariant::whereIn('id', $variantIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $extraIds = collect($data['items'])
                ->flatMap(fn ($item) => $item['extra_ids'] ?? [])
                ->unique();

            $extras = Extra::whereIn('id', $extraIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $productQuantities = [];
            $variantQuantities = [];
            $extraQuantities = [];

            $preparedItems = [];
            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $product = $products[$item['product_id']] ?? null;

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => 'Uno de los productos ya no está disponible.',
                    ]);
                }

                $variant = $variants[$item['variant_id']] ?? null;

                if (!$variant || $variant->product_id !== $product->id) {
                    throw ValidationException::withMessages([
                        'items' => "La presentación seleccionada para {$product->name} no es válida.",
                    ]);
                }

                $quantity = $item['quantity'];

                // Acumular existencias del producto o de su presentación.
                if ($product->category === 'drinks') {
                    $variantQuantities[$variant->id] =
                        ($variantQuantities[$variant->id] ?? 0) + $quantity;
                } else {
                    $productQuantities[$product->id] =
                        ($productQuantities[$product->id] ?? 0) + $quantity;
                }

                $selectedExtraIds = $item['extra_ids'] ?? [];

                $attachedExtraIds = $product->extras()
                    ->whereIn('extras.id', $selectedExtraIds)
                    ->pluck('extras.id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                if (count($attachedExtraIds) !== count($selectedExtraIds)) {
                    throw ValidationException::withMessages([
                        'items' => "Uno de los extras seleccionados para {$product->name} no está disponible.",
                    ]);
                }

                $selectedExtras = collect($selectedExtraIds)->map(
                    fn ($id) => $extras[$id]
                );

                foreach ($selectedExtraIds as $extraId) {
                    $extraQuantities[$extraId] =
                        ($extraQuantities[$extraId] ?? 0) + $quantity;
                }

                $extrasTotal = $selectedExtras->sum(
                    fn ($extra) => (float) $extra->price
                );

                $unitPrice = (float) $product->price
                    + (float) $variant->delta
                    + $extrasTotal;

                $lineTotal = $unitPrice * $quantity;

                $preparedItems[] = [
                    'product' => $product,
                    'variant' => $variant,
                    'extras' => $selectedExtras,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];

                $subtotal += $lineTotal;
            }

            // Verificar existencias de hamburguesas y hot dogs.
            foreach ($productQuantities as $productId => $quantity) {
                $product = $products[$productId];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "No hay suficientes existencias de {$product->name}.",
                    ]);
                }
            }

            // Verificar existencias de cada presentación de bebida.
            foreach ($variantQuantities as $variantId => $quantity) {
                $variant = $variants[$variantId];

                if ($variant->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "No hay suficientes existencias de {$variant->name}.",
                    ]);
                }
            }

            // Verificar existencias de cada extra.
            foreach ($extraQuantities as $extraId => $quantity) {
                $extra = $extras[$extraId];

                if ($extra->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "No hay suficientes existencias del extra {$extra->name}.",
                    ]);
                }
            }

            // Descontar productos.
            foreach ($productQuantities as $productId => $quantity) {
                $products[$productId]->decrement('stock', $quantity);
            }

            // Descontar presentaciones de bebidas.
            foreach ($variantQuantities as $variantId => $quantity) {
                $variants[$variantId]->decrement('stock', $quantity);
            }

            // Descontar extras.
            foreach ($extraQuantities as $extraId => $quantity) {
                $extras[$extraId]->decrement('stock', $quantity);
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

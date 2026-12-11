<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Extra;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class CustomizeController extends Controller
{
    public function __invoke(): Response
    {
        $products = Product::with(['variants', 'extras'])
            ->orderBy('id')
            ->get()
            ->map(fn (Product $product) => [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'category' => $product->category,
                'price' => (float) $product->price,
                'stock' => $product->stock,
                'image' => $product->image,

                'variants' => $product->variants->map(fn ($variant) => [
                    'id' => $variant->id,
                    'name' => $variant->name,
                    'delta' => (float) $variant->delta,
                    'stock' => (int) $variant->stock,
                ]),

                'extraIds' => $product->extras->pluck('id')->values(),
            ]);

        return Inertia::render('esp/customer/Customize', [
            'products' => $products,

            'extras' => Extra::orderBy('name')
                ->get(['id', 'name', 'price', 'stock'])
                ->map(fn ($extra) => [
                    'id' => $extra->id,
                    'name' => $extra->name,
                    'price' => (float) $extra->price,
                    'stock' => (int) $extra->stock,
                ]),
        ]);
    }
}

<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('esp/customer/Menu', [
            'products' => Product::with(['variants', 'extras'])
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
                    ]),
                    'extraIds' => $product->extras->pluck('id')->values(),
                ]),
        ]);
    }
}
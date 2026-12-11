<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Extra;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InventoryController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('esp/admin/Inventory', [
            'products' => Product::with('variants')
                ->orderBy('name')
                ->get()
                ->map(fn (Product $product) => [
                    'id' => $product->id,
                    'name' => $product->name,
                    'description' => $product->description,
                    'category' => $product->category,
                    'stock' => $product->stock,
                    'image' => $product->image,
                    'variants' => $product->variants->map(fn ($variant) => [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'stock' => $variant->stock,
                    ]),
                ]),

            'extras' => Extra::orderBy('name')
                ->get()
                ->map(fn (Extra $extra) => [
                    'id' => $extra->id,
                    'name' => $extra->name,
                    'price' => $extra->price,
                    'stock' => $extra->stock,
                ]),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update([
            'stock' => $data['stock'],
        ]);

        return back()->with('success', 'Existencias actualizadas correctamente.');
    }

    public function updateVariant(Request $request, ProductVariant $variant)
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $variant->update([
            'stock' => $data['stock'],
        ]);

        return back()->with('success', 'Existencias de la presentación actualizadas correctamente.');
    }

    public function updateExtra(Request $request, Extra $extra)
    {
        $data = $request->validate([
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $extra->update([
            'stock' => $data['stock'],
        ]);

        return back()->with('success', 'Existencias del extra actualizadas correctamente.');
    }
}

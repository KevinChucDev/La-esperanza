<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extra;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('esp/admin/Products', [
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
                        'stock' => $variant->stock,
                    ]),
                    'extraIds' => $product->extras->pluck('id')->values(),
                ]),

            'extras' => Extra::orderBy('name')
                ->get()
                ->map(fn (Extra $extra) => [
                    'id' => $extra->id,
                    'name' => $extra->name,
                    'price' => (float) $extra->price,
                    'stock' => $extra->stock,
                ]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'category' => ['required', 'in:burgers,dogs,drinks'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],

            'variants' => ['required', 'array', 'min:1'],
            'variants.*.name' => ['required', 'string', 'max:100'],
            'variants.*.delta' => ['required', 'numeric', 'min:0'],
            'variants.*.stock' => [
                'required_if:category,drinks',
                'nullable',
                'integer',
                'min:0',
            ],

            'extra_ids' => ['nullable', 'array'],
            'extra_ids.*' => ['integer', 'exists:extras,id'],
        ]);

        DB::transaction(function () use ($request, $data) {
            $image = $request->hasFile('image')
                ? '/storage/' . $request->file('image')->store('products', 'public')
                : null;

            $product = Product::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'category' => $data['category'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'image' => $image,
            ]);

            foreach ($data['variants'] as $variant) {
                $product->variants()->create([
                    'name' => $variant['name'],
                    'delta' => $variant['delta'],
                    'stock' => $data['category'] === 'drinks'
                        ? $variant['stock']
                        : 0,
                ]);
            }

            $product->extras()->sync($data['extra_ids'] ?? []);
        });

        return back()->with('success', 'Producto registrado correctamente.');
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'category' => ['required', 'in:burgers,dogs,drinks'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],

            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'variants.*.name' => ['required', 'string', 'max:100'],
            'variants.*.delta' => ['required', 'numeric', 'min:0'],
            'variants.*.stock' => [
                'required_if:category,drinks',
                'nullable',
                'integer',
                'min:0',
            ],

            'extra_ids' => ['nullable', 'array'],
            'extra_ids.*' => ['integer', 'exists:extras,id'],
        ]);

        DB::transaction(function () use ($request, $data, $product) {
            if ($request->hasFile('image')) {
                $oldImage = $product->image;

                $image = '/storage/' . $request->file('image')
                    ->store('products', 'public');

                if ($oldImage && str_starts_with($oldImage, '/storage/')) {
                    Storage::disk('public')->delete(
                        substr($oldImage, strlen('/storage/'))
                    );
                }

                $data['image'] = $image;
            }

            $product->update([
                'name' => $data['name'],
                'description' => $data['description'],
                'category' => $data['category'],
                'price' => $data['price'],
                'stock' => $data['stock'],
                'image' => $data['image'] ?? $product->image,
            ]);

            $savedVariantIds = [];

            foreach ($data['variants'] as $variantData) {
                $attributes = [
                    'name' => $variantData['name'],
                    'delta' => $variantData['delta'],
                ];

                if ($data['category'] === 'drinks') {
                    $attributes['stock'] = $variantData['stock'];
                }

                if (!empty($variantData['id'])) {
                    $variant = $product->variants()
                        ->whereKey($variantData['id'])
                        ->firstOrFail();

                    $variant->update($attributes);
                } else {
                    $variant = $product->variants()->create([
                        ...$attributes,
                        'stock' => $data['category'] === 'drinks'
                            ? $variantData['stock']
                            : 0,
                    ]);
                }

                $savedVariantIds[] = $variant->id;
            }

            $product->variants()
                ->whereNotIn('id', $savedVariantIds)
                ->delete();

            $product->extras()->sync($data['extra_ids'] ?? []);
        });

        return back()->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product)
    {
        DB::transaction(function () use ($product) {
            if ($product->image && str_starts_with($product->image, '/storage/')) {
                Storage::disk('public')->delete(
                    substr($product->image, strlen('/storage/'))
                );
            }

            $product->delete();
        });

        return back()->with('success', 'Producto eliminado correctamente.');
    }

    public function storeExtra(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:extras,name'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            $extra = Extra::create($data);

            Product::where('category', '!=', 'drinks')
                ->get()
                ->each(fn (Product $product) => $product->extras()->attach($extra->id));
        });

        return back()->with('success', 'Extra registrado correctamente.');
    }

    public function updateExtra(Request $request, Extra $extra)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:extras,name,' . $extra->id],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $extra->update($data);

        return back()->with('success', 'Extra actualizado correctamente.');
    }

    public function destroyExtra(Extra $extra)
    {
        $extra->delete();

        return back()->with('success', 'Extra eliminado correctamente.');
    }
}

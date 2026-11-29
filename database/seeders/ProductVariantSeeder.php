<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductVariantSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();

        foreach ($products as $product) {
            $product->variants()->updateOrCreate(
                ['name' => 'Normal'],
                ['delta' => 0]
            );
        }
    }
}
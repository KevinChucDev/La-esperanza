<?php

namespace Database\Seeders;

use App\Models\Extra;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ExtraSeeder extends Seeder
{
    public function run(): void
    {
        $extras = [
            'Queso extra' => 10,
            'Cebolla extra' => 5,
            'Tocino' => 15,
            'Aguacate' => 12,
            'Jalapeños' => 5,
        ];

        foreach ($extras as $name => $price) {
            $extra = Extra::updateOrCreate(
                ['name' => $name],
                ['price' => $price]
            );

            $products = Product::whereIn('name', [
                'Hamburguesa clásica',
                'Hamburguesa doble',
                'Hamburguesa de pollo',
                'Hot dog especial',
                'Hot dog clásico',
            ])->get();

            $extra->products()->syncWithoutDetaching(
                $products->pluck('id')
            );
        }
    }
}
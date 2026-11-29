<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name' => 'Hamburguesa clásica',
                'description' => 'Carne de res, queso, lechuga y tomate.',
                'category' => 'burgers',
                'price' => 65,
                'stock' => 24,
                'image' => '/images/hamburguesa-clasica.jpg',
            ],
            [
                'name' => 'Hamburguesa doble',
                'description' => 'Doble carne de res, doble queso y aderezo de la casa.',
                'category' => 'burgers',
                'price' => 85,
                'stock' => 16,
                'image' => '/images/hambDo.jpg',
            ],
            [
                'name' => 'Hamburguesa de pollo',
                'description' => 'Carne de pollo empanizada, lechuga, tomate y mayonesa.',
                'category' => 'burgers',
                'price' => 75,
                'stock' => 11,
                'image' => '/images/hambPo.jpg',
            ],
            [
                'name' => 'Hot dog especial',
                'description' => 'Salchicha, aderezos y complementos.',
                'category' => 'dogs',
                'price' => 45,
                'stock' => 6,
                'image' => '/images/hot.jpg',
            ],
            [
                'name' => 'Hot dog clásico',
                'description' => 'Hot dog clásico con todos los ingredientes.',
                'category' => 'dogs',
                'price' => 30,
                'stock' => 30,
                'image' => '/images/hotC.jpg',
            ],
            [
                'name' => 'Refresco 600 ml',
                'description' => 'Bien frío para acompañar tu pedido.',
                'category' => 'drinks',
                'price' => 25,
                'stock' => 38,
                'image' => '/images/coca600.jpg',
            ],
            [
                'name' => 'Agua de Jamaica',
                'description' => 'Agua de jamaica natural, perfecta para acompañar tu pedido.',
                'category' => 'drinks',
                'price' => 25,
                'stock' => 25,
                'image' => '/images/aguaJa.jpg',
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}

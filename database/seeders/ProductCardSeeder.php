<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductCardSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'name'        => '101 червона роза',
                'description' => 'Розкішний букет з 101 червоної троянди. Висота стебла 60 см.',
                'price'       => 3280.00,
                'image'       => null,
                'sort_order'  => 1,
                'is_active'   => true,
            ],
            [
                'name'        => '25 рожевих троянд',
                'description' => 'Ніжний букет з 25 рожевих троянд. Ідеально для романтичного подарунку.',
                'price'       => 1680.00,
                'image'       => null,
                'sort_order'  => 2,
                'is_active'   => true,
            ],
            [
                'name'        => 'Кошик з хризантемами',
                'description' => 'Яскравий кошик з мікс хризантем. Чудово підходить для привітань.',
                'price'       => 1275.00,
                'image'       => null,
                'sort_order'  => 3,
                'is_active'   => true,
            ],
            [
                'name'        => 'Букет "Весна"',
                'description' => 'Ніжний весняний букет із тюльпанів та фрезій.',
                'price'       => 2320.00,
                'image'       => null,
                'sort_order'  => 4,
                'is_active'   => true,
            ],
            [
                'name'        => 'Піоновидні троянди',
                'description' => 'Розкішні піоновидні троянди — справжній символ ніжності.',
                'price'       => 2890.00,
                'image'       => null,
                'sort_order'  => 5,
                'is_active'   => true,
            ],
            [
                'name'        => 'Квіти в коробці',
                'description' => 'Стильна шляпна коробка з трояндами та декором.',
                'price'       => 1890.00,
                'image'       => null,
                'sort_order'  => 6,
                'is_active'   => true,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->insert(array_merge($product, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}

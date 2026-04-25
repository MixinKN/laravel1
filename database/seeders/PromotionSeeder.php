<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromotionSeeder extends Seeder
{
    public function run(): void
    {
        $promotions = [
            [
                'title'   => 'Знижки на всі букети по передзамовленню на 8 березня',
                'text'    => 'Замовте букет заздалегідь та отримайте знижку до 20%. Доставка у зручний для вас час.',
                'is_active' => true,
            ],
            [
                'title'   => 'Безкоштовна доставка при замовленні від 1500 грн',
                'text'    => 'Замовляйте улюблені квіти та отримуйте безкоштовну доставку по місту.',
                'is_active' => true,
            ],
            [
                'title'   => 'Подарунок кожному клієнту',
                'text'    => 'При замовленні букету — листівка з персональним побажанням у подарунок.',
                'is_active' => true,
            ],
        ];

        foreach ($promotions as $promo) {
            DB::table('promotions')->insert(array_merge($promo, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}

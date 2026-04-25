<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdvantageSeeder extends Seeder
{
    public function run(): void
    {
        $advantages = [
            [
                'icon'        => '📸',
                'title'       => 'Фото доставки',
                'description' => 'Надсилаємо фото ваших букетів перед доставкою',
                'sort_order'  => 1,
            ],
            [
                'icon'        => '🎥',
                'title'       => 'Відео відліку моментів',
                'description' => 'Записуємо відео вручення квітів на пам\'ять',
                'sort_order'  => 2,
            ],
            [
                'icon'        => '🎁',
                'title'       => 'Подарунок кожному клієнту',
                'description' => 'Приємний бонус при кожному замовленні від нас',
                'sort_order'  => 3,
            ],
        ];

        foreach ($advantages as $adv) {
            DB::table('advantages')->insert(array_merge($adv, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}

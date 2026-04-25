<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $reviews = [
            [
                'author_name' => 'Олена Коваленко',
                'content'     => 'Замовляла букет для мами на день народження. Квіти були свіжі, доставили вчасно. Мама була в захваті! Дякую за прекрасний сервіс.',
                'rating'      => 5,
            ],
            [
                'author_name' => 'Андрій Мельник',
                'content'     => 'Відмінний магазин! Вже вдруге замовляю тут букети. Завжди свіжі квіти, гарне пакування. Рекомендую всім.',
                'rating'      => 5,
            ],
            [
                'author_name' => 'Наталя Петренко',
                'content'     => 'Замовила букет піонів — просто казка! Флористи підібрали все ідеально. Дівчата на роботі питали де купила. Тепер тільки тут.',
                'rating'      => 5,
            ],
            [
                'author_name' => 'Михайло Сидоренко',
                'content'     => 'Дуже задоволений сервісом. Швидка доставка, букет виглядав навіть краще ніж на фото. Обовʼязково ще замовлю.',
                'rating'      => 5,
            ],
        ];

        foreach ($reviews as $review) {
            DB::table('reviews')->insert(array_merge($review, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}

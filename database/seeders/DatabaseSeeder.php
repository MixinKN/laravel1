<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AboutSeeder::class,
            PromotionSeeder::class,
            AdvantageSeeder::class,
            ContactSeeder::class,
            ReviewSeeder::class,
            ProductCardSeeder::class,
        ]);
    }
}

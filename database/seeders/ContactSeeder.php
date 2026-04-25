<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('contacts')->insert([
            'phone'      => '+38 (067) 829 30 30',
            'email'      => 'flowers.ukraine2014@gmail.com',
            'address'    => 'м. Київ, вул. Хрещатик, 1',
            'work_hours' => 'Пн-Нд: 8:00 — 22:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

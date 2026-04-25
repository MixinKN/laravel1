<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AboutSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('abouts')->insert([
            'title'   => 'Flowers Ukraine — квіти з душею',
            'content' => 'Ми — флористична майстерня з багаторічним досвідом. Щодня ми створюємо букети, які передають емоції та роблять моменти незабутніми. Наші флористи з любов\'ю підбирають кожну квітку, щоб ваш подарунок був справді особливим. Доставляємо по всій Україні.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

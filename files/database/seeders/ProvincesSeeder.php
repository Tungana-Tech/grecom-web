<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProvincesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('provinces')->insert([
            ['id' => 1, 'name' => 'Kongo Central', 'created' => '2024-12-05 08:58:25'],
            ['id' => 2, 'name' => 'Nord-Kivu',     'created' => '2024-11-13 14:40:35'],
            ['id' => 3, 'name' => 'Aucune',         'created' => '2025-04-08 10:58:47'],
            ['id' => 4, 'name' => 'Sud Kivu',       'created' => '2024-11-13 14:53:07'],
            ['id' => 5, 'name' => 'Ituri',          'created' => '2024-11-13 15:48:08'],
            ['id' => 6, 'name' => 'Kinshasa',       'created' => '2024-11-20 14:49:34'],
        ]);
    }
}

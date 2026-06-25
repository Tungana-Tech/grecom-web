<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitiesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('cities')->insert([
            ['id' =>  1, 'name' => 'Beni',       'province_id' => 2, 'created' => '2024-11-13 14:46:12', 'updated_at' => '2024-11-13 14:46:12'],
            ['id' =>  2, 'name' => 'Kabare',      'province_id' => 4, 'created' => '2024-11-13 15:45:29', 'updated_at' => '2024-11-13 15:45:29'],
            ['id' =>  3, 'name' => 'Matadi',      'province_id' => 1, 'created' => '2024-12-05 09:00:10', 'updated_at' => '2024-12-05 09:00:10'],
            ['id' =>  4, 'name' => 'Kalehe',      'province_id' => 4, 'created' => '2024-11-13 15:45:42', 'updated_at' => '2024-11-13 15:45:42'],
            ['id' =>  5, 'name' => 'Nyiragongo',  'province_id' => 2, 'created' => '2024-11-13 14:43:31', 'updated_at' => '2024-11-13 14:43:31'],
            ['id' =>  6, 'name' => 'Rutshuru',    'province_id' => 2, 'created' => '2024-11-13 14:42:27', 'updated_at' => '2024-11-13 14:42:27'],
            ['id' =>  7, 'name' => 'Walikale',    'province_id' => 2, 'created' => '2024-11-13 14:45:57', 'updated_at' => '2024-11-13 14:45:57'],
            ['id' =>  8, 'name' => 'Masisi',      'province_id' => 2, 'created' => '2024-11-13 14:43:01', 'updated_at' => '2024-11-13 14:43:01'],
            ['id' =>  9, 'name' => 'Goma',        'province_id' => 2, 'created' => '2024-11-13 14:41:55', 'updated_at' => '2024-11-13 14:41:55'],
            ['id' => 10, 'name' => 'Lubero',      'province_id' => 2, 'created' => '2024-11-13 14:46:27', 'updated_at' => '2024-11-13 14:46:27'],
            ['id' => 11, 'name' => 'Aucune',      'province_id' => 6, 'created' => '2024-11-20 14:49:34', 'updated_at' => '2024-11-20 14:49:34'],
            ['id' => 12, 'name' => 'Walungu',     'province_id' => 4, 'created' => '2024-11-13 15:46:30', 'updated_at' => '2024-11-13 15:46:30'],
            ['id' => 13, 'name' => 'Fizi',        'province_id' => 4, 'created' => '2024-11-13 15:44:47', 'updated_at' => '2024-11-13 15:44:47'],
            ['id' => 14, 'name' => 'Idjwi',       'province_id' => 4, 'created' => '2024-11-13 15:45:15', 'updated_at' => '2024-11-13 15:45:15'],
            ['id' => 15, 'name' => 'Shabunda',    'province_id' => 4, 'created' => '2024-11-13 15:46:14', 'updated_at' => '2024-11-13 15:46:14'],
            ['id' => 16, 'name' => 'Aucune',      'province_id' => 3, 'created' => '2025-04-08 10:58:47', 'updated_at' => '2025-04-08 10:58:47'],
            ['id' => 17, 'name' => 'Mwenga',      'province_id' => 4, 'created' => '2024-11-13 15:45:55', 'updated_at' => '2024-11-13 15:45:55'],
            ['id' => 18, 'name' => 'Aucune',      'province_id' => null, 'created' => '2025-03-03 17:10:27', 'updated_at' => '2025-03-03 17:10:27'],
            ['id' => 19, 'name' => 'Boma',        'province_id' => 1, 'created' => '2024-12-05 08:59:10', 'updated_at' => '2024-12-05 08:59:10'],
        ]);
    }
}

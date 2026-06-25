<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CentersSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('centers')->insert([
            ['id' =>  2, 'name' => 'Apex testing center',                     'city' => '8',  'address' => '1923 BOND CIR NE',          'center_type' => 'Testing center',      'created' => '2026-01-18 14:48:19', 'province_id' => 3],
            ['id' =>  3, 'name' => 'Abraham Leporp processing center',         'city' => '7',  'address' => 'Standard St',               'center_type' => 'Collection center',   'created' => '2026-01-18 14:48:48', 'province_id' => 4],
            ['id' =>  5, 'name' => 'Sanga ventures ltd',                       'city' => '7',  'address' => '36 Queen Ann Road  BS5 9TX', 'center_type' => 'Warehouse',           'created' => '2026-01-18 15:04:11', 'province_id' => 4],
            ['id' =>  7, 'name' => 'xyz center',                               'city' => '3',  'address' => 'Nairobi',                   'center_type' => 'Aggregation center',  'created' => '2026-03-23 15:17:47', 'province_id' => null],
            ['id' =>  9, 'name' => 'Abc Center',                               'city' => '5',  'address' => '1923 BOND CIR NE',          'center_type' => 'Processing center',   'created' => '2026-03-23 15:32:10', 'province_id' => null],
            ['id' => 11, 'name' => 'Kisaju collection center',                 'city' => '2',  'address' => 'Koinage Street, Chai house', 'center_type' => 'Collection center',  'created' => '2026-03-23 15:33:22', 'province_id' => 1],
        ]);
    }
}

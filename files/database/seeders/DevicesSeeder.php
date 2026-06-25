<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DevicesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('devices')->insert([
            ['id' => 4, 'name' => '50:DE:9D:71:FE:68', 'device_id' => '50:DE:9D:71:FE:68', 'status' => 'Active', 'created' => '2026-01-06 06:49:12'],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClustersSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('clusters')->insert([
            ['id' => 1, 'name' => 'Goma Cluster',     'description' => 'This is the Goma Cluster',     'created' => '2026-01-27 09:42:41'],
            ['id' => 2, 'name' => 'Lubero Cluster',   'description' => 'This is Lubero Cluster.',       'created' => '2026-01-27 11:11:11'],
            ['id' => 5, 'name' => 'Walikale Cluster', 'description' => 'This is the Walikale Cluster',  'created' => '2026-01-27 11:28:33'],
        ]);
    }
}

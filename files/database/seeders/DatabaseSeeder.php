<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ProvincesSeeder::class,
            CitiesSeeder::class,
            ClustersSeeder::class,
            CooperativesSeeder::class,
            CentersSeeder::class,
            DevicesSeeder::class,
            ProductsSeeder::class,
            PaymentSettingsSeeder::class,
            TransportersSeeder::class,
        ]);
    }
}

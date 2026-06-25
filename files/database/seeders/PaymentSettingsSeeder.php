<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentSettingsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('payment_settings')->insert([
            ['id' => 1, 'farmer_price_per_kg' => 200, 'created' => '2026-01-26 17:52:20', 'currency' => 'CDF'],
        ]);
    }
}

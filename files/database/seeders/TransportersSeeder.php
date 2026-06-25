<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransportersSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('transporters')->insert([
            ['id' => 1, 'name' => 'Wells Fargo',        'email' => 'tysonosore1@gmail.com', 'phone' => '0705961060', 'vehicle_registration_number' => 'KUI700L', 'vehicle_type' => 'Pickup',    'national_id' => '73676323',         'transporter_number' => 'TR-20260118-YXDG', 'created' => '2026-01-18 12:51:09'],
            ['id' => 2, 'name' => 'G4S',                'email' => 'tysonosore1@gmail.com', 'phone' => '0705961060', 'vehicle_registration_number' => 'KMN890L', 'vehicle_type' => 'Truck',     'national_id' => '7637673',          'transporter_number' => 'TR-20260118-OVUP', 'created' => '2026-01-18 13:04:09'],
            ['id' => 3, 'name' => 'Wave',               'email' => 'tysonosore1@gmail.com', 'phone' => '0705961060', 'vehicle_registration_number' => 'KOP890M', 'vehicle_type' => 'Motorbike', 'national_id' => '48893323',         'transporter_number' => 'TR-20260118-OSZC', 'created' => '2026-01-18 13:04:50'],
            ['id' => 4, 'name' => 'Tyson Wanjala Osore','email' => 'tysonosore1@gmail.com', 'phone' => '0705961060', 'vehicle_registration_number' => 'KMG987X', 'vehicle_type' => 'Truck',     'national_id' => 'LKI-900-OIU-900', 'transporter_number' => 'TR-20260118-SKHS', 'created' => '2026-01-18 13:05:29'],
        ]);
    }
}

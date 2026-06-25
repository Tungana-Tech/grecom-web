<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'id' => 1, 'name' => 'Miel Naturel',
                'image' => 'uploads/file-1731591472490.jpg',
                'description' => 'Miel naturel récolté par les apiculteurs locaux de la province du Nord Kivu',
                'price' => 10, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => '9', 'location' => 'Goma, Nord-Kivu',
            ],
            [
                'id' => 2, 'name' => 'Hydromel',
                'image' => 'uploads/file-1731591588935.jpg',
                'description' => 'Vin Naturel fait à base du Miel Naturel au Nord Kivu',
                'price' => 10, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => '9', 'location' => 'Goma, Nord-Kivu',
            ],
            [
                'id' => 3, 'name' => "Cire d'abeille",
                'image' => 'uploads/file-1731591552916.jpg',
                'description' => 'Fondue par les apiculteurs locaux et mise en forme par GRECOM-RDC',
                'price' => 7, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => '9', 'location' => 'Goma, Nord-Kivu',
            ],
            [
                'id' => 4, 'name' => 'Propolis',
                'image' => null,
                'description' => 'Substances résineuses issues des ruches locales de la province du Nord Kivu',
                'price' => 5, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => '9', 'location' => 'Nord-Kivu',
            ],
            [
                'id' => 5, 'name' => "Ruches d'abeilles (Langstroth)",
                'image' => 'uploads/file-1741688713905.jpg',
                'description' => 'Ruche Langstroth fabriquée à base du bois local Mungoma Ngoma',
                'price' => 50, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => '9', 'location' => 'Goma, Nord-Kivu',
            ],
            [
                'id' => 6, 'name' => 'Ruche connectée (IoT)',
                'image' => null,
                'description' => "Munie d'un dispositif d'installation d'un capteur IoT",
                'price' => 75, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => '9', 'location' => 'Goma, Nord-Kivu',
            ],
            [
                'id' => 7, 'name' => 'Miel Multifloral',
                'image' => 'uploads/file-1729490795656.png',
                'description' => 'Le miel multifloral est récolté à partir du nectar de différentes espèces de fleurs. Produit par les apiculteurs du Kivu.',
                'price' => 12, 'created' => '2026-05-28 15:36:57',
                'province_id' => null, 'city_id' => null, 'address' => null,
                'status' => '1', 'cooperative_id' => null, 'location' => 'Nord-Kivu',
            ],
        ]);
    }
}

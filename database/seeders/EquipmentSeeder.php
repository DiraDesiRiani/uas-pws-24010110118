<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Equipment;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['name' => 'Gitar Elektrik', 'category' => 'gitar', 'stock' => 4, 'rental_price' => 25000],
            ['name' => 'Drum Set', 'category' => 'drum', 'stock' => 2, 'rental_price' => 50000],
            ['name' => 'Mic Vokal', 'category' => 'mic', 'stock' => 6, 'rental_price' => 10000],
        ];

        foreach ($data as $item) {
            Equipment::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Manufacturer;

class ManufacturerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $manufacturers = [
            [
                'name' => 'Honda',
                'slug' => 'honda'
            ],
            [
                'name' => 'Aprilia',
                'slug' => 'aprilia'
            ],
            [
                'name' => 'Yamaha',
                'slug' => 'yamaha'
            ],
            [
                'name' => 'Kawasaki',
                'slug' => 'kawasaki'
            ]
        ];

        foreach ($manufacturers as $manufacturer) {

            Manufacturer::updateOrCreate(['slug' => $manufacturer['slug']],$manufacturer);

        }
    }
}

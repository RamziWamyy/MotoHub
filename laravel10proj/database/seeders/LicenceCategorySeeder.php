<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LicenceCategory;

class LicenceCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'code' => 'A1',
                'name' => 'A1 Licence'
            ],
            [
                'code' => 'A2',
                'name' => 'A2 Licence'
            ],
            [
                'code' => 'A',
                'name' => 'A Licence'
            ]
        ];

        foreach ($categories as $category) {

            LicenceCategory::updateOrCreate(
                ['code' => $category['code']],
                $category
            );

        }
    }
}

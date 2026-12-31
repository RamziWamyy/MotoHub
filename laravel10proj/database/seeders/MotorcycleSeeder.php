<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use App\Models\Motorcycle;
use App\Models\Manufacturer;
use App\Models\Category;
use App\Models\LicenceCategory;

class MotorcycleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $motorcycles = [

            [
                'manufacturer_slug' => 'honda',
                'category_slug' => 'sport',
                'name' => 'CBR500R',
                'slug' => 'honda-cbr500r',
                'description' => 'A sporty motorcycle suitable for everyday riding.',
                'model_year' => 2025,
                'price' => 7490,
                'engine_cc' => 471,
                'power_kw' => 35,
                'weight_kg' => 191,
                'stock_quantity' => 3,
                'is_featured' => true,
                'is_active' => true,
                'image' => 'images/motorcycles/honda-cbr500r.jpg',
                'licences' => ['A2', 'A']
            ],

            [
                'manufacturer_slug' => 'aprilia',
                'category_slug' => 'sport',
                'name' => 'RS 457',
                'slug' => 'aprilia-rs-457',
                'description' => 'A lightweight sport motorcycle.',
                'model_year' => 2025,
                'price' => 6990,
                'engine_cc' => 457,
                'power_kw' => 35,
                'weight_kg' => 175,
                'stock_quantity' => 2,
                'is_featured' => true,
                'is_active' => true,
                'image' => 'images/motorcycles/aprilia-rs-457.jpg',
                'licences' => ['A2', 'A']
            ],

            [
                'manufacturer_slug' => 'yamaha',
                'category_slug' => 'naked',
                'name' => 'MT-07',
                'slug' => 'yamaha-mt-07',
                'description' => 'A versatile naked motorcycle.',
                'model_year' => 2025,
                'price' => 7990,
                'engine_cc' => 689,
                'power_kw' => 54,
                'weight_kg' => 184,
                'stock_quantity' => 0,
                'is_featured' => true,
                'is_active' => true,
                'image' => 'images/motorcycles/yamaha-mt-07.jpg',
                'licences' => ['A']
            ],

            [
                'manufacturer_slug' => 'kawasaki',
                'category_slug' => 'sport',
                'name' => 'Ninja 500',
                'slug' => 'kawasaki-ninja-500',
                'description' => 'A sport motorcycle combining practicality and performance.',
                'model_year' => 2025,
                'price' => 6500,
                'engine_cc' => 451,
                'power_kw' => 33.4,
                'weight_kg' => 171,
                'stock_quantity' => 4,
                'is_featured' => false,
                'is_active' => true,
                'image' => 'images/motorcycles/kawasaki-ninja-500.jpg',
                'licences' => ['A2', 'A']
            ]

        ];

        foreach ($motorcycles as $data) {

            $manufacturer = Manufacturer::where(
                'slug',
                $data['manufacturer_slug']
            )->firstOrFail();

            $category = Category::where(
                'slug',
                $data['category_slug']
            )->firstOrFail();

            $attributes = Arr::except($data, [
                'manufacturer_slug',
                'category_slug',
                'image',
                'licences'
            ]);

            $attributes['manufacturer_id'] = $manufacturer->id;
            $attributes['category_id'] = $category->id;

            $motorcycle = Motorcycle::updateOrCreate(
                ['slug' => $data['slug']],
                $attributes
            );

            $motorcycle->images()->updateOrCreate(
                ['sort_order' => 0],
                [
                    'path' => $data['image'],
                    'alt_text' => $manufacturer->name . ' ' . $motorcycle->name
                ]
            );

            $licenceIds = LicenceCategory::whereIn(
                'code',
                $data['licences']
            )->pluck('id')->toArray();

            $motorcycle->licenceCategories()->sync($licenceIds);

        }
    }
}

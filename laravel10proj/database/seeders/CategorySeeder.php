<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Sport', 'slug' => 'sport'],
            ['name' => 'Naked', 'slug' => 'naked'],
            ['name' => 'Adventure', 'slug' => 'adventure'],
            ['name' => 'Cruiser', 'slug' => 'cruiser']
        ];

        foreach ($categories as $category) {

            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );

        }
    }
}

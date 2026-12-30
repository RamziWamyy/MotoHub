<?php

namespace App\Support;

class DemoMotorcycles
{
    public static function all(): array
    {
        return [
            [
                'name' => 'Honda CBR500R',
                'slug' => 'honda-cbr500r',
                'manufacturer' => 'Honda',
                'category' => 'Sport',
                'engine_cc' => 471,
                'price' => 7490,
                'stock' => 3,
                'featured' => true,
                'image' => 'images/motorcycles/honda-cbr500r.jpg',
                'description' => 'A sporty motorcycle suitable for everyday riding.'
            ],
            [
                'name' => 'Aprilia RS 457',
                'slug' => 'aprilia-rs-457',
                'manufacturer' => 'Aprilia',
                'category' => 'Sport',
                'engine_cc' => 457,
                'price' => 6990,
                'stock' => 2,
                'featured' => true,
                'image' => 'images/motorcycles/aprilia-rs-457.jpg',
                'description' => 'A lightweight sport motorcycle designed for an engaging riding experience.'
            ],
            [
                'name' => 'Yamaha MT-07',
                'slug' => 'yamaha-mt-07',
                'manufacturer' => 'Yamaha',
                'category' => 'Naked',
                'engine_cc' => 689,
                'price' => 7990,
                'stock' => 0,
                'featured' => true,
                'image' => 'images/motorcycles/yamaha-mt-07.jpg',
                'description' => 'A versatile naked motorcycle with distinctive styling.'
            ],
            [
                'name' => 'Kawasaki Ninja 500',
                'slug' => 'kawasaki-ninja-500',
                'manufacturer' => 'Kawasaki',
                'category' => 'Sport',
                'engine_cc' => 451,
                'price' => 6500,
                'stock' => 4,
                'featured' => false,
                'image' => 'images/motorcycles/kawasaki-ninja-500.jpg',
                'description' => 'A sport motorcycle combining everyday practicality with sporty styling.'
            ]
        ];
    }
}
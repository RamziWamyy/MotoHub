<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $categories = [
            'Sport',
            'Naked',
            'Adventure',
            'Cruiser'
        ];

        $featuredMotorcycles = [
            [
                'name' => 'Honda CBR500R',
                'category' => 'Sport',
                'engine_cc' => 471,
                'price' => 7490,
                'stock' => 3
            ],
            [
                'name' => 'Aprilia RS 457',
                'category' => 'Sport',
                'engine_cc' => 457,
                'price' => 6990,
                'stock' => 2
            ],
            [
                'name' => 'Yamaha MT-07',
                'category' => 'Naked',
                'engine_cc' => 689,
                'price' => 7990,
                'stock' => 0
            ]
        ];

        return view('home', compact(
            'categories',
            'featuredMotorcycles'
        ));
    }
}
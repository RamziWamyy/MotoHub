<?php

namespace App\Http\Controllers;

use App\Support\DemoMotorcycles;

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

        $featuredMotorcycles = collect(DemoMotorcycles::all())
            ->where('featured', true);

        return view('home', compact(
            'categories',
            'featuredMotorcycles'
        ));
    }
}
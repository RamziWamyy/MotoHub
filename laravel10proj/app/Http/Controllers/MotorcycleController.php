<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;

class MotorcycleController extends Controller
{
    public function index()
    {
        $motorcycles = Motorcycle::with([
            'manufacturer',
            'category',
            'images'
        ])->where('is_active', true)
            ->get();

        return view('motorcycles.index', compact('motorcycles'));
    }

    public function show(string $slug)
    {
        $motorcycle = Motorcycle::with([
            'manufacturer',
            'category',
            'images',
            'licenceCategories'
        ])
        ->where('slug', $slug)
        ->where('is_active', true)
        ->firstOrFail();

        return view('motorcycles.show', compact('motorcycle'));
    }
}
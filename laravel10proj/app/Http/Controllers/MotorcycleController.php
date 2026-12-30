<?php

namespace App\Http\Controllers;

use App\Support\DemoMotorcycles;

class MotorcycleController extends Controller
{
    public function index()
    {
        $motorcycles = DemoMotorcycles::all();

        return view('motorcycles.index', compact('motorcycles'));
    }

    public function show(string $slug)
    {
        $motorcycle = collect(DemoMotorcycles::all())
            ->firstWhere('slug', $slug);

        if (!$motorcycle) {
            abort(404);
        }

        return view('motorcycles.show', compact('motorcycle'));
    }
}
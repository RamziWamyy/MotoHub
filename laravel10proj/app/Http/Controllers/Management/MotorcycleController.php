<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\Manufacturer;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;


class MotorcycleController extends Controller
{
    
    public function index()
    {
        $motorcycles = Motorcycle::with(['manufacturer','category'])->latest()->paginate(10);
        return view('management.motorcycles.index', compact('motorcycles'));
    }

    
    public function create()
    {
        $manufacturers = Manufacturer::orderBy('name')->get();

        $categories = Category::orderBy('name')->get();

        return view('management.motorcycles.create', compact('manufacturers','categories'));
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'manufacturer_id' => 'required|exists:manufacturers,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'description' => 'required|string|max:5000',
            'model_year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0|max:99999999.99',
            'engine_cc' => 'required|integer|min:1|max:10000',
            'power_kw' => 'required|numeric|min:0.01|max:999.99',
            'weight_kg' => 'required|numeric|min:1|max:999.99',
            'stock_quantity' => 'required|integer|min:0|max:10000',
            'is_featured' => 'required|boolean',
            'is_active' => 'required|boolean',
        ]);

        $manufacturer = Manufacturer::findOrFail($validated['manufacturer_id']);

        $baseSlug = Str::slug(
                $manufacturer->name . ' ' .
                $validated['name'] . ' ' .
                $validated['model_year']
            );

        $slug = $baseSlug;
        $counter = 1;


        //Checking if it already exists..
        while (Motorcycle::where('slug', $slug)->exists()) 
        {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        Motorcycle::create($validated);

        return redirect()->route('management.motorcycles.index')->with('success', 'Motorcycle created successfully.');
    }

   
    public function show(Motorcycle $motorcycle)
    {
       
    }

    
    public function edit(Motorcycle $motorcycle)
    {
       
    }

    
    public function update(Request $request, Motorcycle $motorcycle)
    {
        
    }

    
    public function destroy(Motorcycle $motorcycle)
    {
        
    }
}

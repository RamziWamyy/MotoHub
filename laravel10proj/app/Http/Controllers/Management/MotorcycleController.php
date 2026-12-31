<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\Manufacturer;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Http\Requests\SaveMotorcycleRequest;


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

   
    public function store(SaveMotorcycleRequest  $request)
    {
        $validated = $request->validated();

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
        $manufacturers = Manufacturer::orderBy('name')->get();

        $categories = Category::orderBy('name')->get();

        return view('management.motorcycles.edit', compact('motorcycle','manufacturers','categories'));
    }

    
    public function update(SaveMotorcycleRequest  $request, Motorcycle $motorcycle)
    {
        $validated = $request->validated();

        $motorcycle->update($validated);

        return redirect()->route('management.motorcycles.index')->with('success', 'Motorcycle updated successfully.');
    }

    
    public function destroy(Motorcycle $motorcycle)
    {
        if ($motorcycle->enquiries()->exists() || $motorcycle->testRideBookings()->exists()) 
        {
            return redirect()->route('management.motorcycles.index')
                ->with('error',
                        'This motorcycle cannot be deleted because it has customer enquiries or test ride bookings. 
                        Consider marking it as inactive instead.');
        }
        else
        {
            $motorcycle->delete();
            return redirect()->route('management.motorcycles.index')->with('success', 'Motorcycle deleted successfully.');
        }
    }
}

<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Motorcycle;
use App\Models\Manufacturer;
use App\Models\Category;
use Illuminate\Support\Str;
use App\Http\Requests\SaveMotorcycleRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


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

   
    public function store(SaveMotorcycleRequest $request)
    {
        $validated = $request->validated();

        $altText = $validated['alt_text'] ?? null;

        unset($validated['image'], $validated['alt_text']);

        $manufacturer = Manufacturer::findOrFail($validated['manufacturer_id']);

        $baseSlug = Str::slug(
            $manufacturer->name . ' ' .
            $validated['name'] . ' ' .
            $validated['model_year']
        );

        $slug = $baseSlug;
        $counter = 1;

        while (Motorcycle::where('slug', $slug)->exists()) 
        {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        $path = null;

        if ($request->hasFile('image')) 
        {

            $path = $request->file('image')->store('motorcycle-uploads', 'public');

            if (!$path) 
            {
                return back()->withInput()->with('error', 'Image upload failed.');
            }
        }

        try 
        {

            $motorcycle = DB::transaction(function () use ($validated,$path,$altText) 
            {

                $motorcycle = Motorcycle::create($validated);

                if ($path) 
                {

                    $motorcycle->images()->create([
                        'path' => 'storage/' . $path,
                        'alt_text' => $altText,
                        'sort_order' => 1,
                    ]);
                }

                return $motorcycle;
            });

        } 
        catch (\Throwable $exception) 
        {

            if ($path) 
            {
                Storage::disk('public')->delete($path);
            }

            throw $exception;
        }

        return redirect()->route('management.motorcycles.show', $motorcycle)->with('success', 'Motorcycle created successfully.');
    }

   
    public function show(Motorcycle $motorcycle)
    {
        $motorcycle->load(['manufacturer','category','images','licenceCategories']);

        return view('management.motorcycles.show', compact('motorcycle'));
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
    if ($motorcycle->enquiries()->exists() ||$motorcycle->testRideBookings()->exists()) 
    {
        return redirect()->route('management.motorcycles.index')->with('error',
                'This motorcycle cannot be deleted because it has customer enquiries or test ride bookings. Consider marking it as inactive instead.');
    }

    $imagePaths = $motorcycle->images()->pluck('path');

    $motorcycle->delete();

    $cleanupFailed = false;

    foreach ($imagePaths as $path) 
    {

        if (str_starts_with($path, 'storage/motorcycle-uploads/')) 
        {

            $deleted = Storage::disk('public')->delete(substr($path, strlen('storage/')));

            if (!$deleted) 
            {
                $cleanupFailed = true;
            }
        }
    }

    if ($cleanupFailed) 
    {

        return redirect()->route('management.motorcycles.index')->with('error','Motorcycle deleted, but some uploaded image files could not be removed.');
    }

        return redirect()->route('management.motorcycles.index')->with('success', 'Motorcycle deleted successfully.');
}
}

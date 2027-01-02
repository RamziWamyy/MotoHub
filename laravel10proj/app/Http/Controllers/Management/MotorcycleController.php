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
use App\Models\LicenceCategory;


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

        $licenceCategories = LicenceCategory::orderBy('code')->get();

        return view('management.motorcycles.create', compact('manufacturers','categories','licenceCategories'));
    }

   
    public function store(SaveMotorcycleRequest $request)
    {
       $validated = $request->validated();

        $altText = $validated['alt_text'] ?? null;

        $licenceIds = $validated['licence_category_ids'] ?? [];

        unset($validated['image'], $validated['alt_text'],$validated['licence_category_ids']);

        $manufacturer = Manufacturer::findOrFail($validated['manufacturer_id']);

        $baseSlug = Str::slug(
            $manufacturer->name . ' ' .
            $validated['name'] . ' ' .
            $validated['model_year']
        );

        $baseSlug = rtrim( Str::limit($baseSlug, 180, ''), '-');

        if ($baseSlug === '') 
        {
            $baseSlug = 'motorcycle';
        }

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

            $motorcycle = DB::transaction(function () use ($validated,$path,$altText,$licenceIds) 
            {

                $motorcycle = Motorcycle::create($validated);
                $motorcycle->licenceCategories()->sync($licenceIds);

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

        $licenceCategories = LicenceCategory::orderBy('code')->get();

        return view('management.motorcycles.show', compact('motorcycle','licenceCategories'));
    }

    
    public function edit(Motorcycle $motorcycle)
{
    $manufacturers = Manufacturer::orderBy('name')->get();

    $categories = Category::orderBy('name')->get();

    $licenceCategories = LicenceCategory::orderBy('code')->get();

    $motorcycle->load('licenceCategories');

    return view('management.motorcycles.edit', compact('motorcycle', 'manufacturers','categories','licenceCategories'));
}

    
    public function update( SaveMotorcycleRequest $request,Motorcycle $motorcycle)
    {
        $validated = $request->validated();

        $licenceIds = $validated['licence_category_ids'] ?? [];

        unset($validated['licence_category_ids']);

        DB::transaction(function () use ($motorcycle,$validated,$licenceIds) 
        {

            $motorcycle->update($validated);

            $motorcycle->licenceCategories()->sync($licenceIds);
        });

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

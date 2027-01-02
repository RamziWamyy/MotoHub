<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Manufacturer;
use Illuminate\Http\Request;
use App\Http\Requests\SaveManufacturerRequest;
use Illuminate\Support\Str;


class ManufacturerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $manufacturers = Manufacturer::withCount('motorcycles')
                                                ->orderBy('name')
                                                ->paginate(10);

        return view('management.manufacturers.index',compact('manufacturers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('management.manufacturers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveManufacturerRequest  $request)
    {
        $validated = $request->validated();

        $baseSlug = Str::slug($validated['name']);

        if ($baseSlug === '') 
        {
            $baseSlug = 'manufacturer';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (Manufacturer::where('slug', $slug)->exists()) 
        {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        Manufacturer::create($validated);

        return redirect()
            ->route('management.manufacturers.index')
            ->with('success', 'Manufacturer created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Manufacturer $manufacturer)
    {
        return view('management.manufacturers.edit',compact('manufacturer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveManufacturerRequest $request, Manufacturer $manufacturer)
    {
        $manufacturer->update($request->validated());

        return redirect()
            ->route('management.manufacturers.index')
            ->with('success', 'Manufacturer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Manufacturer $manufacturer)
    {
        if ($manufacturer->motorcycles()->exists()) 
        {

            return redirect()
                ->route('management.manufacturers.index')
                ->with( 'error','This manufacturer cannot be deleted because it has associated motorcycles.');
        }

        $manufacturer->delete();

        return redirect()
            ->route('management.manufacturers.index')
            ->with('success', 'Manufacturer deleted successfully.');
    }
}

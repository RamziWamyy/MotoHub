<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Motorcycle;
use Illuminate\Support\Facades\Storage;

class MotorcycleImageController extends Controller
{
    public function store(Request $request, Motorcycle $motorcycle)
    {
        $validated = $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'alt_text' => 'required|string|max:150',
        ]);

        $path = $request->file('image')->store('motorcycle-uploads', 'public');

        if (!$path) 
        {
            return back()->with('error', 'Image upload failed.');
        }

        try 
        {
            $motorcycle->images()->create([
                'path' => 'storage/' . $path,
                'alt_text' => $validated['alt_text'],
                'sort_order' => $motorcycle->images()->max('sort_order') + 1,
            ]);
        } 
        catch (\Throwable $exception) 
        {
            Storage::disk('public')->delete($path);

            throw $exception;
        }

        return redirect()->route('management.motorcycles.show', $motorcycle)->with('success', 'Motorcycle image uploaded successfully.');
    }

    public function destroy(Motorcycle $motorcycle, int $image)
    {
        $motorcycleImage = $motorcycle->images()->findOrFail($image);

        $path = $motorcycleImage->path;

        $motorcycleImage->delete();

        if (str_starts_with($path, 'storage/motorcycle-uploads/')) 
        {

            $deleted = Storage::disk('public')
                ->delete(substr($path, strlen('storage/')));

            if (!$deleted) 
            {
                return back()->with('error','Image removed from the database, but the uploaded file could not be removed.');
            }
        }

        return redirect()->route('management.motorcycles.show', $motorcycle)->with('success', 'Motorcycle image deleted successfully.');
    }
}

<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Motorcycle;

class MotorcycleLicenceController extends Controller
{
    public function update(Request $request, Motorcycle $motorcycle)
    {
        $validated = $request->validate([
            'licence_category_ids' => 'nullable|array',
            'licence_category_ids.*' => 'integer|distinct|exists:licence_categories,id',
        ]);

        $motorcycle->licenceCategories()->sync($validated['licence_category_ids'] ?? []);

        return redirect()->route('management.motorcycles.show', $motorcycle)->with('success', 'Licence categories updated successfully.');
    }
}

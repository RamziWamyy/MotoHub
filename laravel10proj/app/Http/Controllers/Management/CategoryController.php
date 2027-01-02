<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveCategoryRequest;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::withCount('motorcycles')
                                        ->orderBy('name')
                                        ->paginate(10);

        return view('management.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('management.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SaveCategoryRequest  $request)
    {
        $validated = $request->validated();

        $baseSlug = Str::slug($validated['name']);

        if ($baseSlug === '') 
        {
            $baseSlug = 'category';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (Category::where('slug', $slug)->exists()) 
        {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        $validated['slug'] = $slug;

        Category::create($validated);

        return redirect()
            ->route('management.categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view( 'management.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SaveCategoryRequest $request, Category $category)
    {
        $category->update($request->validated());

        return redirect()
            ->route('management.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->motorcycles()->exists()) 
        {

            return redirect()
                ->route('management.categories.index')
                ->with(
                    'error',
                    'This category cannot be deleted because it has associated motorcycles.'
                );
        }

        $category->delete();

        return redirect()
            ->route('management.categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}

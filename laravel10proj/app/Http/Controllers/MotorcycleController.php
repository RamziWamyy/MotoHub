<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\LicenceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MotorcycleController extends Controller
{
    public function index(Request $request)
    {
        $validator = Validator::make($request->query(),[
            'manufacturer' => 'nullable|string|max:150',
            'category' => 'nullable|string|max:150',
            'licence' => 'nullable|string|max:10',
            'max_price' => 'nullable|numeric|min:0|max:99999999.99',
            'max_engine_cc' => 'nullable|integer|min:1|max:10000',
            'sort' => 'nullable|in:newest,price_asc,price_desc,engine_asc,engine_desc'
        ]);

        if($validator->fails())
        {
            return redirect()->route('motorcycles.index')->withErrors($validator);
        }
        else
        {
            $filters = $validator->validated();

            $query = Motorcycle::with([
                'manufacturer','category','images'
            ])->where('is_active',true);

            //Manufact filter
            if(!empty($filters['manufacturer']))
            {
                $query->whereHas('manufacturer',function ($q) use ($filters){

                    $q->where('slug',$filters['manufacturer']);
                });
            }

            //Catego filter
            if(!empty($filters['category']))
            {
                $query->whereHas('category',function ($q) use ($filters){

                    $q->where('slug',$filters['category']);
                });
            }


            //License filter
            if(!empty($filters['licence']))
            {
                $query->whereHas('licenceCategories',function ($q) use ($filters){

                    $q->where('code',$filters['licence']);
                });
            }


            // Max price filter
            if(isset($filters['max_price']))
            {
                $query->where('price','<=',$filters['max_price']);
            }

            // Max Engine cc
            if(isset($filters['max_engine_cc']))
            {
                $query->where('engine_cc','<=',$filters['max_engine_cc']);
            }


            //Sorting

            switch($filters['sort'] ?? 'newest')
            {
                case 'price_asc':
                    $query->orderBy('price', 'asc');
                break;

                case 'price_desc':
                    $query->orderBy('price', 'desc');
                break;

                case 'engine_asc':
                    $query->orderBy('engine_cc', 'asc');
                break;

                case 'engine_desc':
                    $query->orderBy('engine_cc', 'desc');
                break;

                default:
                    $query->latest();
                break;
            }

            $motorcycles = $query->orderBy('id', 'desc')
            ->paginate(9)
            ->appends($filters);
            
            $manufacturers = Manufacturer::orderBy('name')->get();

            $categories = Category::orderBy('name')->get();

            $licenceCategories = LicenceCategory::orderBy('id')->get();
            
            return view('motorcycles.index', compact('motorcycles','manufacturers','categories','licenceCategories','filters'));
            
        }
    }

    public function show(string $slug)
    {
        $motorcycle = Motorcycle::with(['manufacturer','category','images', 'licenceCategories'])
                                ->where('slug', $slug)
                                ->where('is_active', true)
                                ->firstOrFail();

        return view('motorcycles.show', compact('motorcycle'));
    }
}
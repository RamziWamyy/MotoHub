<?php

namespace App\Http\Controllers;

use App\Models\Motorcycle;
use App\Models\Category;


class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('id')->get();

        $featuredMotorcycles = Motorcycle::with([
        'manufacturer','category','images'])->where('is_featured',true)
                                            ->where('is_active',true)
                                            ->get();

        return view('home',compact('categories','featuredMotorcycles'));
    }
}
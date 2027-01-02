<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Motorcycle;
use App\Models\Manufacturer;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\TestRideBooking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMotorcycles = Motorcycle::count();

        $totalManufacturers = Manufacturer::count();

        $totalCategories = Category::count();

        $outOfStockMotorcycles = Motorcycle::where('stock_quantity', 0)->count();

        $activeMotorcycles = Motorcycle::where('is_active', true)->count();

        $totalEnquiries = Enquiry::count();

        $totalBookings = TestRideBooking::count();

        $pendingBookings = TestRideBooking::where('status', 'Pending')->count();

        return view('management.dashboard', compact('totalMotorcycles','totalManufacturers','totalCategories','outOfStockMotorcycles','activeMotorcycles','totalEnquiries','totalBookings','pendingBookings'));
    }
}

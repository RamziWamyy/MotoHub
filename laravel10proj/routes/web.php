<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MotorcycleController;
use App\Http\Controllers\Management\DashboardController;
use App\Http\Controllers\Management\MotorcycleController as ManagementMotorcycleController;
use App\Http\Controllers\Management\MotorcycleImageController;
use App\Http\Controllers\Management\MotorcycleLicenceController;
use App\Http\Controllers\Management\ManufacturerController;
use App\Http\Controllers\Management\CategoryController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\Management\EnquiryController as ManagementEnquiryController;
use App\Http\Controllers\TestRideBookingController;
use App\Http\Controllers\Management\TestRideBookingController as ManagementTestRideBookingController;
use App\Http\Controllers\MotorcycleComparisonController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/',[HomeController::class,'index'])->name('home');

Route::get('/motorcycles', [MotorcycleController::class, 'index'])->name('motorcycles.index');

Route::get('/motorcycles/{slug}', [MotorcycleController::class, 'show'])->name('motorcycles.show');

Route::post('/motorcycles/{slug}/enquiries', [EnquiryController::class, 'store'])->name('motorcycles.enquiries.store')->middleware('throttle:5,1');

Route::post( '/motorcycles/{slug}/test-ride-bookings', [TestRideBookingController::class, 'store'])->name('motorcycles.test-ride-bookings.store')->middleware('throttle:5,1');


Route::get( '/compare-motorcycles',[MotorcycleComparisonController::class, 'index'])->name('comparison.index');

Route::post('/compare-motorcycles/{motorcycle:slug}',[MotorcycleComparisonController::class, 'store'])->name('comparison.store');

Route::delete( '/compare-motorcycles/{id}', [MotorcycleComparisonController::class, 'destroy'])->whereNumber('id')->name('comparison.destroy');

Route::delete('/compare-motorcycles',[MotorcycleComparisonController::class, 'clear'])->name('comparison.clear');

if(app()->environment('local')){
    Route::prefix('management')
        ->name('management.')
        ->group(function ()
        {
            Route::get('/',[DashboardController::class,'index'])->name('dashboard');

            Route::resource('motorcycles', ManagementMotorcycleController::class);

            Route::post('motorcycles/{motorcycle}/images',[MotorcycleImageController::class,'store'])->name('motorcycles.images.store');

            Route::delete('motorcycles/{motorcycle}/images/{image}',[MotorcycleImageController::class,'destroy'])->name('motorcycles.images.destroy');

            Route::put('motorcycles/{motorcycle}/licences',[MotorcycleLicenceController::class,'update'])->name('motorcycles.licences.update');

            Route::resource('manufacturers',ManufacturerController::class)->except(['show']);

            Route::resource('categories', CategoryController::class)->except(['show']);

            Route::resource('enquiries', ManagementEnquiryController::class)->only(['index', 'show']);

            Route::patch( 'enquiries/{enquiry}/status',[ManagementEnquiryController::class, 'updateStatus'])->name('enquiries.status.update');

            Route::resource('test-ride-bookings',ManagementTestRideBookingController::class)->parameters(['test-ride-bookings' => 'booking'])->only(['index', 'show']);

            Route::patch( 'test-ride-bookings/{booking}/status', [ManagementTestRideBookingController::class, 'updateStatus'])->name('test-ride-bookings.status.update');
        });
}
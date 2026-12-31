<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MotorcycleController;
use App\Http\Controllers\Management\DashboardController;
use App\Http\Controllers\Management\MotorcycleController as ManagementMotorcycleController;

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

if(app()->environment('local')){
    Route::prefix('management')
        ->name('management.')
        ->group(function (){
            Route::get('/',[DashboardController::class,'index'])->name('dashboard');

            Route::resource('motorcycles',ManagementMotorcycleController::class)->only(['index','create','store','edit','update','destroy']);
        });
}
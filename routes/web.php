<?php
use App\Http\Controllers\DashboardController;


use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/command-center', [DashboardController::class, 'index'])->name('dashboard.command');
Route::get('/live-data', [DashboardController::class, 'getRealTimeData'])->name('dashboard.live');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified'
])->group(function () {
    
    // Your existing dashboard route
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Your existing add-real-data route
    Route::get('/add-real-data', function () {
        return view('add-real-data');
    })->name('add-real-data');

    // *** ADD THE NEW CODE HERE ***
    Route::get('/command-center', [DashboardController::class, 'index'])->name('dashboard.command');
});
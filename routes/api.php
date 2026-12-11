<?php

use App\Http\Controllers\SensorIngestController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Java sensor gateway posts readings here (X-Api-Key header required)
Route::post('/sensor-readings', [SensorIngestController::class, 'store'])
    ->middleware('throttle:120,1');

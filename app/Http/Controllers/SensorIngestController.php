<?php

namespace App\Http\Controllers;

use App\Models\SensorData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Receives readings from the Java sensor gateway (java-sensor-gateway/).
 * Protected by a shared secret sent in the X-Api-Key header.
 */
class SensorIngestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $expected = (string) config('services.sensor.api_key');
        $given = (string) $request->header('X-Api-Key');

        if ($expected === '' || !hash_equals($expected, $given)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $data = $request->validate([
            'entry_name' => 'required|string|max:255',
            'temp'       => 'required|numeric|between:-50,150',
            'humidity'   => 'required|numeric|between:0,100',
            'co2'        => 'required|numeric|min:0',
        ]);

        $reading = SensorData::create($data);

        return response()->json(['id' => $reading->id], 201);
    }
}

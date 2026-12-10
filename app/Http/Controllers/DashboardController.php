<?php

namespace App\Http\Controllers;
use App\Services\RiskAnalysisService;

use Illuminate\Http\Request;
use App\Models\SensorData; // Make sure this matches your model name

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Get the latest reading for the "Hero" cards
        $latest = SensorData::latest()->first();

        // 2. SCALABILITY: Get count of unique sensors
        $totalSensors = SensorData::distinct('entry_name')->count('entry_name');

        // 3. Get recent history for the Real-Time Graph (last 20 readings)
        $history = SensorData::latest()->take(20)->get()->reverse()->values();

        // 4. Return the view with the data
        return view('dashboard.command_center', [
            'latest' => $latest,
            'totalSensors' => $totalSensors,
            'history' => $history
        ]);
    }

    // Fetch latest data for the AJAX "Heartbeat"
// Fetch latest data (with DEMO SIMULATION for the "Live" look)
  public function getRealTimeData()
    {
        // 1. Get Real Data (or default to 0 if empty)
        $latest = SensorData::latest()->first();
        if (!$latest) {
            return response()->json(['temp' => 0, 'status' => 'OFFLINE']);
        }

        // 2. Run the AI Simulation
        $ai = new RiskAnalysisService();
        $report = $ai->analyzeSiloRisk($latest);

        // 3. Send Everything to the Browser
        return response()->json([
            'temp' => $latest->temp,
            'humidity' => $latest->humidity,
            'co2' => $latest->co2,
            'timestamp' => now()->format('H:i:s'),
            'ai_report' => $report // <--- This contains the Cluster Info!
        ]);
    }

    
}
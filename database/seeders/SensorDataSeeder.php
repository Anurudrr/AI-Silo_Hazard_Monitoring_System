<?php

namespace Database\Seeders;

use App\Models\SensorData;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SensorDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
{
    // Generate 20 records (one for each of the last 20 hours)
    for ($i = 0; $i < 20; $i++) {
        \App\Models\SensorData::create([
            'entry_name' => 'ESP32-Main-01', // Sensor ID
            'temp' => 25 + $i,              // Temp rises from 25 to 45 (Hot!)
            'humidity' => 50 - $i,          // Humidity drops from 50 to 30 (Dry!)
            'co2' => 400 + ($i * 20),       // Gas rises from 400 to 800
            'spoiled_in_days' => 5,         // Dummy value
            'created_at' => now()->subHours(20 - $i), // Time stamps
        ]);
    }
}
}

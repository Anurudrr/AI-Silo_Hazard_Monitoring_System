<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Silo Command Center') }}
            </h2>
            <div class="bg-blue-100 text-blue-800 text-sm font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                Active Sensors: {{ $totalSensors }} / {{ $totalSensors }}
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 border-l-8 border-green-500">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">SYSTEM STATUS: <span class="text-green-600">SAFE</span></h3>
                        <p class="text-sm text-gray-500">Combustion Risk Index: Low (12%)</p>
                    </div>
                    <div class="flex space-x-2">
                        <div class="h-8 w-8 rounded-full bg-green-500 shadow-lg shadow-green-500/50"></div> <div class="h-8 w-8 rounded-full bg-gray-200 opacity-30"></div>
                        <div class="h-8 w-8 rounded-full bg-gray-200 opacity-30"></div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <div class="space-y-6">
                    <div class="bg-white shadow-xl sm:rounded-lg p-6 flex items-center justify-between">
                        <div>
                            <div class="text-gray-500 text-sm">Avg Temperature</div>
                            <div class="text-3xl font-bold text-gray-800">{{ $latest->temp ?? '--' }}°C</div>
                        </div>
                        <div class="text-red-500 text-xs font-bold">Max Limit: 60°C</div>
                    </div>

                    <div class="bg-white shadow-xl sm:rounded-lg p-6 flex items-center justify-between">
                        <div>
                            <div class="text-gray-500 text-sm">Humidity</div>
                            <div class="text-3xl font-bold text-gray-800">{{ $latest->humidity ?? '--' }}%</div>
                        </div>
                        <div class="text-blue-500 text-xs font-bold">Risk: < 20%</div>
                    </div>

                    <div class="bg-white shadow-xl sm:rounded-lg p-6 flex items-center justify-between">
                        <div>
                            <div class="text-gray-500 text-sm">Gas Level (CO2)</div>
                            <div class="text-3xl font-bold text-gray-800">{{ $latest->co2 ?? '--' }} PPM</div>
                        </div>
                        <div class="text-orange-500 text-xs font-bold">Alert: > 800</div>
                    </div>
                </div>

                <div class="lg:col-span-2 bg-white shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Live Environmental Trends</h3>
                    <canvas id="sensorChart" height="200"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="bg-white shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Sensor Grid Matrix</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-gray-500">ID</th>
                                    <th class="px-4 py-2 text-left text-gray-500">Zone (X,Y)</th>
                                    <th class="px-4 py-2 text-left text-gray-500">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr>
                                    <td class="px-4 py-2">ESP32-01</td>
                                    <td class="px-4 py-2">Zone A (1,1)</td>
                                    <td class="px-4 py-2 text-green-600 font-bold">Online</td>
                                </tr>
                                <tr>
                                    <td class="px-4 py-2 text-gray-400">ESP32-02</td>
                                    <td class="px-4 py-2 text-gray-400">Zone A (1,2)</td>
                                    <td class="px-4 py-2 text-gray-400">Offline</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="bg-gray-800 text-white shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-blue-400 mb-2">AI Prediction Engine</h3>
                    <div class="bg-gray-900 p-4 rounded mb-4 border border-gray-700">
                        <p class="text-sm">Risk Assessment:</p>
                        <p class="text-xl font-mono text-green-400">NO THERMAL RUNAWAY DETECTED</p>
                        <p class="text-xs text-gray-500 mt-1">Projection: Stable for next 6 hours.</p>
                    </div>

                    <h4 class="text-sm font-bold text-gray-400 mb-2">Recent Event Log</h4>
                    <ul class="text-xs space-y-2 font-mono">
                        <li class="text-green-400">[10:00:01] System Check: All sensors calibrated.</li>
                        <li class="text-yellow-400">[09:45:12] Warning: Minor Temp Spike (+2°C) in Zone A.</li>
                        <li class="text-gray-500">[09:30:00] Data Sync: 150 packets received.</li>
                    </ul>
                </div>
            </div>

            <div class="bg-white shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Manual Controls</h3>
                <div class="flex gap-4">
                    <button class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded shadow">
                        ⚠ TEST ALARM
                    </button>
                    <button class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded shadow">
                        Silence Buzzer
                    </button>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                        Toggle Ventilation Fan
                    </button>
                </div>
            </div>

        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // 1. Receive data from Laravel (passed via Controller)
            const rawData = @json($history);

            // 2. Process data arrays for the chart
            // We reverse the logic here: The 'history' is sorted oldest-to-newest for the graph
            const labels = rawData.map(d => new Date(d.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            const tempData = rawData.map(d => d.temp);
            const gasData = rawData.map(d => d.co2);

            // 3. Draw the Chart
            const ctx = document.getElementById('sensorChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Temperature (°C)',
                            data: tempData,
                            borderColor: 'rgb(239, 68, 68)', // Red line
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            borderWidth: 2,
                            tension: 0.4, // Smooth curves
                            fill: true
                        },
                        {
                            label: 'Gas Level (PPM)',
                            data: gasData,
                            borderColor: 'rgb(59, 130, 246)', // Blue line
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                            yAxisID: 'y_gas', // Separate axis
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    interaction: {
                        mode: 'index',
                        intersect: false,
                    },
                    scales: {
                        y: {
                            type: 'linear',
                            display: true,
                            position: 'left',
                            title: { display: true, text: 'Temperature (°C)' }
                        },
                        y_gas: {
                            type: 'linear',
                            display: true,
                            position: 'right',
                            grid: { drawOnChartArea: false }, // Hide grid lines for cleanliness
                            title: { display: true, text: 'Gas (PPM)' }
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Silo Command Center</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    <!-- @vite(['resources/css/app.css', 'resources/js/app.js']) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        slate: {
                            850: '#1e293b',
                            900: '#0f172a',
                            950: '#020617',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Custom Scrollbar for Sci-Fi look */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-200 min-h-screen selection:bg-green-500 selection:text-black">

    <nav class="border-b border-slate-800 bg-slate-900/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 flex items-center gap-2">
                        <span class="text-2xl animate-pulse">☢</span>
                        <h1 class="font-mono font-bold text-xl tracking-widest text-green-500 uppercase">
                            SILO<span class="text-white">COMMAND</span>
                        </h1>
                    </div>
                    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex h-full items-center">
                        <a href="{{ route('dashboard') }}" class="text-slate-400 hover:text-white text-xs font-mono uppercase tracking-widest transition">
                            < Back to Menu
                        </a>
                    </div>
                </div>
                <div class="flex items-center">
                    <div class="bg-blue-500/10 border border-blue-500/50 text-blue-400 text-xs font-mono px-3 py-1 rounded shadow-[0_0_15px_rgba(59,130,246,0.3)]">
                        ACTIVE NODES: <span class="text-white font-bold ml-2">{{ $totalSensors }} / {{ $totalSensors }}</span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 bg-slate-900/80 backdrop-blur-md border border-slate-700/50 rounded-xl p-6 relative overflow-hidden shadow-[0_0_50px_rgba(0,0,0,0.5)] group">
                    <div class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-green-500 rounded-full opacity-10 blur-3xl animate-pulse"></div>
                    
                    <div class="flex justify-between items-start relative z-10">
                        <div>
                            <h3 class="text-slate-500 text-xs font-mono uppercase tracking-[0.2em] mb-2">System Integrity Status</h3>
                            <div class="text-5xl font-black text-white tracking-tighter flex items-center gap-4 mb-2">
                                <span class="text-green-500 drop-shadow-[0_0_15px_rgba(34,197,94,0.6)]">SAFE</span>
                                <span class="text-xs font-mono bg-green-500/20 text-green-400 px-2 py-1 rounded border border-green-500/30">NORMAL OPS</span>
                            </div>
                            <p class="text-slate-400 text-sm font-mono">Combustion Risk Index: <span class="text-green-400 font-bold">12%</span> (Stable)</p>
                        </div>
                        
                        <div class="flex flex-col gap-3 bg-slate-950 p-3 rounded-full border border-slate-800 shadow-inner">
                            <div class="h-4 w-4 rounded-full bg-green-500 shadow-[0_0_20px_#22c55e] animate-pulse"></div> <div class="h-4 w-4 rounded-full bg-slate-800"></div>
                            <div class="h-4 w-4 rounded-full bg-slate-800"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-black border border-slate-800 rounded-xl p-4 font-mono text-xs shadow-2xl overflow-hidden flex flex-col h-full relative">
                    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-green-500/5 pointer-events-none opacity-20"></div>
                    
                    <div class="flex justify-between items-center mb-3 border-b border-slate-800 pb-2">
                        <span class="text-blue-400 font-bold tracking-wider">AI_RISK_ENGINE_V1.0</span>
                        <span class="flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-2 w-2 rounded-full bg-green-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                        </span>
                    </div>
                    <div class="flex-1 space-y-2 overflow-y-auto text-slate-400 custom-scrollbar">
                        <p>> Initializing sensor grid handshake...</p>
                        <p>> <span class="text-green-500">[SUCCESS]</span> Connection established (15ms).</p>
                        <p>> Analyzing thermal patterns...</p>
                        <p>> <span class="text-green-500">[OK]</span> No hotspots detected.</p>
                        <p>> Humidity trend: <span class="text-yellow-500">DROPPING</span> (-2%)</p>
                        <p>> Calculating combustion probability...</p>
                        <p>> Result: <span class="text-blue-400">LOW PROBABILITY</span></p>
                        <p class="animate-pulse text-green-500 font-bold">_</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-red-500/50 transition duration-500 group relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition">
                        <svg class="w-16 h-16 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path d="M13.5 10a2.5 2.5 0 11-5 0 2 2.5 2.5 0 015 0z" /><path fill-rule="evenodd" d="M10 0a10 10 0 100 20 10 10 0 000-20zm0 18a8 8 0 100-16 8 8 0 000 16z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="text-slate-500 text-xs font-mono uppercase mb-1">Avg Temperature</div>
                    <div class="text-4xl font-mono text-white font-bold tracking-tighter">{{ $latest->temp ?? '--' }}<span class="text-lg text-slate-500 ml-1">°C</span></div>
                    <div class="w-full bg-slate-800 h-1 mt-4 rounded-full overflow-hidden">
                        <div class="bg-gradient-to-r from-red-600 to-orange-500 h-full w-[45%] shadow-[0_0_10px_#ef4444]"></div>
                    </div>
                    <div class="mt-2 text-right text-[10px] text-red-400 font-mono tracking-widest">LIMIT: 60°C</div>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-blue-500/50 transition duration-500 group relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition">
                        <svg class="w-16 h-16 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="text-slate-500 text-xs font-mono uppercase mb-1">Humidity</div>
                    <div class="text-4xl font-mono text-white font-bold tracking-tighter">{{ $latest->humidity ?? '--' }}<span class="text-lg text-slate-500 ml-1">%</span></div>
                    <div class="w-full bg-slate-800 h-1 mt-4 rounded-full overflow-hidden">
                        <div class="bg-gradient-to-r from-blue-600 to-cyan-500 h-full w-[30%] shadow-[0_0_10px_#3b82f6]"></div>
                    </div>
                    <div class="mt-2 text-right text-[10px] text-blue-400 font-mono tracking-widest">DRY ALERT: < 20%</div>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 hover:border-orange-500/50 transition duration-500 group relative overflow-hidden">
                    <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition">
                        <svg class="w-16 h-16 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 2a1 1 0 011 1v1h1a1 1 0 010 2H6v1a1 1 0 01-2 0V6H3a1 1 0 010-2h1V3a1 1 0 011-1zm0 10a1 1 0 011 1v1h1a1 1 0 110 2H6v1a1 1 0 11-2 0v-1H3a1 1 0 110-2h1v-1a1 1 0 011-1zM12 2a1 1 0 01.967.744L14.146 7.2 17.5 9.134a1 1 0 010 1.732l-3.354 1.935-1.18 4.455a1 1 0 01-1.933 0L9.854 12.8 6.5 10.866a1 1 0 010-1.732l3.354-1.935 1.18-4.455A1 1 0 0112 2z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="text-slate-500 text-xs font-mono uppercase mb-1">Gas Level (CO2)</div>
                    <div class="text-4xl font-mono text-white font-bold tracking-tighter">{{ $latest->co2 ?? '--' }}<span class="text-lg text-slate-500 ml-1">PPM</span></div>
                    <div class="w-full bg-slate-800 h-1 mt-4 rounded-full overflow-hidden">
                        <div class="bg-gradient-to-r from-orange-600 to-yellow-500 h-full w-[15%] shadow-[0_0_10px_#f97316]"></div>
                    </div>
                    <div class="mt-2 text-right text-[10px] text-orange-400 font-mono tracking-widest">WARNING: > 800</div>
                </div>
            </div>

            <div class="bg-slate-900/80 backdrop-blur border border-slate-800 rounded-xl p-1 shadow-2xl">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800/50">
                    <h3 class="text-slate-300 text-sm font-mono uppercase tracking-widest border-l-4 border-blue-500 pl-3">Live Environmental Trends</h3>
                    <div class="flex gap-4 text-[10px] font-mono uppercase">
                        <span class="flex items-center gap-2"><span class="w-3 h-3 bg-red-500/20 border border-red-500 rounded-full"></span> Temperature</span>
                        <span class="flex items-center gap-2"><span class="w-3 h-3 bg-blue-500/20 border border-blue-500 rounded-full"></span> Gas Level</span>
                    </div>
                </div>
                <div class="p-4 relative h-72 w-full">
                    <canvas id="sensorChart"></canvas>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-lg">
                    <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50">
                        <h3 class="text-slate-400 text-xs font-mono uppercase tracking-widest">Active Sensor Matrix</h3>
                    </div>
                    <table class="w-full text-left text-sm text-slate-400">
                        <thead class="bg-black/20 uppercase font-mono text-[10px] text-slate-500">
                            <tr>
                                <th class="px-6 py-3">ID</th>
                                <th class="px-6 py-3">Zone</th>
                                <th class="px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800 font-mono text-xs">
                            <tr class="hover:bg-slate-800/50 transition cursor-pointer group">
                                <td class="px-6 py-4 text-white group-hover:text-blue-400 transition">ESP32-01</td>
                                <td class="px-6 py-4">Zone A (1,1)</td>
                                <td class="px-6 py-4"><span class="bg-green-500/10 text-green-400 px-2 py-1 rounded border border-green-500/20 shadow-[0_0_10px_rgba(34,197,94,0.1)]">ONLINE</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6">
                    <h3 class="text-slate-400 text-xs font-mono uppercase tracking-widest mb-6">Manual Override Controls</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <button class="bg-red-500/10 hover:bg-red-500/20 text-red-500 border border-red-500/50 font-mono font-bold py-4 px-6 rounded transition flex justify-center items-center gap-2 shadow-[0_0_15px_rgba(239,68,68,0.1)] hover:shadow-[0_0_25px_rgba(239,68,68,0.3)]">
                            <span class="animate-pulse">⚠</span> TEST ALARM
                        </button>
                        <button class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 font-mono font-bold py-4 px-6 rounded transition">
                            SILENCE BUZZER
                        </button>
                        <button class="col-span-2 bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 border border-blue-500/50 font-mono font-bold py-3 px-6 rounded transition">
                            TOGGLE VENTILATION FAN
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rawData = @json($history);
            const labels = rawData.map(d => new Date(d.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            const tempData = rawData.map(d => d.temp);
            const gasData = rawData.map(d => d.co2);

            const ctx = document.getElementById('sensorChart').getContext('2d');
            
            // Create "Glowing" Gradients
            let gradientTemp = ctx.createLinearGradient(0, 0, 0, 400);
            gradientTemp.addColorStop(0, 'rgba(239, 68, 68, 0.4)'); // Red Top
            gradientTemp.addColorStop(1, 'rgba(239, 68, 68, 0)');   // Transparent Bottom

            let gradientGas = ctx.createLinearGradient(0, 0, 0, 400);
            gradientGas.addColorStop(0, 'rgba(59, 130, 246, 0.4)'); // Blue Top
            gradientGas.addColorStop(1, 'rgba(59, 130, 246, 0)');   // Transparent Bottom

            // Dark Mode Chart Config
            Chart.defaults.color = '#64748b'; 
            Chart.defaults.borderColor = '#1e293b'; 
            Chart.defaults.font.family = '"JetBrains Mono", monospace';

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Temp (°C)',
                            data: tempData,
                            borderColor: '#ef4444', 
                            backgroundColor: gradientTemp,
                            borderWidth: 2,
                            tension: 0.4,
                            fill: true,
                            pointBackgroundColor: '#ef4444',
                            pointBorderColor: '#0f172a',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'Gas (PPM)',
                            data: gasData,
                            borderColor: '#3b82f6', 
                            backgroundColor: gradientGas,
                            borderWidth: 2,
                            tension: 0.4,
                            yAxisID: 'y_gas',
                            fill: true,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#0f172a',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { position: 'top', align: 'end', labels: { boxWidth: 10, usePointStyle: true } }
                    },
                    scales: {
                        x: { 
                            grid: { display: false },
                            ticks: { maxTicksLimit: 8 }
                        },
                        y: { 
                            position: 'left',
                            grid: { color: '#1e293b' },
                            suggestedMin: 0
                        },
                        y_gas: { 
                            position: 'right', 
                            grid: { display: false },
                            suggestedMin: 0
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
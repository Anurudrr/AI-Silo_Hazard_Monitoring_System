<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Silo Command Center</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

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
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="font-sans antialiased bg-slate-950 text-slate-200 min-h-screen selection:bg-green-500 selection:text-black">

    <div id="toast-container" class="fixed top-20 right-5 z-50 flex flex-col gap-3 pointer-events-none"></div>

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
                    <div id="status-glow" class="absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-green-500 rounded-full opacity-10 blur-3xl animate-pulse"></div>
                    
                    <div class="flex justify-between items-start relative z-10">
                        <div class="w-full">
                            <h3 class="text-slate-500 text-xs font-mono uppercase tracking-[0.2em] mb-2 flex items-center gap-2">
                                <span class="animate-pulse">●</span> AI Threat Analysis
                            </h3>
                            
                            <div class="text-5xl font-black text-white tracking-tighter flex items-center gap-4 mb-2">
                                <span id="ai-status-text" class="text-green-500 drop-shadow-[0_0_15px_rgba(34,197,94,0.6)]">SCANNING...</span>
                                <span id="ai-risk-badge" class="text-xs font-mono bg-slate-800 text-slate-400 px-2 py-1 rounded border border-slate-700">WAITING FOR DATA</span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mt-6 border-t border-slate-800 pt-4">
                                <div class="bg-slate-950/50 p-3 rounded border border-slate-800">
                                    <span class="block text-[10px] text-slate-500 font-mono uppercase tracking-wider mb-1">SENSOR NETWORK</span>
                                    <div class="flex items-center gap-4 text-xs font-mono">
                                        <div>
                                            <span class="block text-green-400 font-bold">01</span>
                                            <span class="text-slate-600">PHYSICAL</span>
                                        </div>
                                        <div class="h-8 w-px bg-slate-800"></div> <div>
                                            <span id="ai-virtual-count" class="block text-blue-400 font-bold">63</span>
                                            <span class="text-slate-600">VIRTUAL</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-slate-950/50 p-3 rounded border border-slate-800">
                                    <span class="block text-[10px] text-slate-500 font-mono uppercase tracking-wider mb-1">DANGER ZONES</span>
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <span id="ai-cluster-count" class="text-2xl font-bold text-white">--</span>
                                            <span class="text-xs text-slate-600 ml-1">CLUSTERS</span>
                                        </div>
                                        <div class="flex gap-0.5">
                                            <span class="w-1 h-1 bg-red-500 rounded-full animate-pulse"></span>
                                            <span class="w-1 h-1 bg-red-500/50 rounded-full"></span>
                                            <span class="w-1 h-1 bg-red-500/20 rounded-full"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="hidden">
                                <span id="ai-score">0</span>
                                <span id="ai-threat-loc">None</span>
                            </div>
                        </div>
                        
                        <div class="flex flex-col gap-3 bg-slate-950 p-4 rounded-lg border border-slate-800 shadow-inner items-center ml-4">
                            <div class="w-8 h-8 rounded-full border-2 border-slate-700 flex items-center justify-center relative">
                                <div id="ai-scanner-dot" class="w-full h-0.5 bg-green-500 absolute animate-spin"></div>
                            </div>
                            <span class="text-[10px] text-slate-500 font-mono text-center">VIRTUAL<br>TWIN</span>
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
                        <p>> Initializing virtual twin...</p>
                        <p>> <span class="text-green-500">[SUCCESS]</span> 63 Nodes Generated.</p>
                        <p>> Physical Handshake: <span class="text-green-500">OK</span> (ESP32).</p>
                        <p>> Running Flood-Fill Algo...</p>
                        <p>> <span class="text-blue-400">WAITING FOR CLUSTERS...</span></p>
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
                    <div class="text-4xl font-mono text-white font-bold tracking-tighter">
                        <span id="live-temp">{{ $latest->temp ?? '--' }}</span><span class="text-lg text-slate-500 ml-1">°C</span>
                    </div>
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
                    <div class="text-4xl font-mono text-white font-bold tracking-tighter">
                        <span id="live-humid">{{ $latest->humidity ?? '--' }}</span><span class="text-lg text-slate-500 ml-1">%</span>
                    </div>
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
                    <div class="text-4xl font-mono text-white font-bold tracking-tighter">
                        <span id="live-gas">{{ $latest->co2 ?? '--' }}</span><span class="text-lg text-slate-500 ml-1">PPM</span>
                    </div>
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
                
                <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden shadow-lg h-full flex flex-col">
                    <div class="px-6 py-4 border-b border-slate-800 bg-slate-900/50 flex justify-between items-center">
                        <div>
                            <h3 class="text-slate-400 text-xs font-mono uppercase tracking-widest">Virtual Twin Matrix</h3>
                            <span class="text-[10px] text-blue-500 font-mono">LAYER 1 (GROUND)</span>
                        </div>
                        
                        <div class="flex gap-1">
                            <button class="px-2 py-1 text-[10px] font-mono bg-blue-600 text-white rounded border border-blue-500">L1</button>
                            <button class="px-2 py-1 text-[10px] font-mono bg-slate-800 text-slate-500 rounded border border-slate-700 hover:border-slate-500">L2</button>
                            <button class="px-2 py-1 text-[10px] font-mono bg-slate-800 text-slate-500 rounded border border-slate-700 hover:border-slate-500">L3</button>
                            <button class="px-2 py-1 text-[10px] font-mono bg-slate-800 text-slate-500 rounded border border-slate-700 hover:border-slate-500">L4</button>
                        </div>
                    </div>

                    <div class="p-6 flex-1 flex items-center justify-center bg-slate-950/30 relative">
                        <div class="absolute inset-0" style="background-image: radial-gradient(#1e293b 1px, transparent 1px); background-size: 20px 20px; opacity: 0.2;"></div>

                        <div class="grid grid-cols-4 gap-3 z-10 w-full max-w-[280px]">
                            @for ($i = 0; $i < 16; $i++)
                                @php
                                    // Logic: Sensor 0 is REAL, others are VIRTUAL
                                    $isReal = ($i == 0); 
                                    $id = '0-' . floor($i / 4) . '-' . ($i % 4); // Dummy Coordinate
                                @endphp

                                <div class="aspect-square relative group cursor-crosshair transition-all duration-300 hover:scale-110
                                    {{ $isReal ? 'bg-green-500/10 border-green-500 shadow-[0_0_15px_rgba(34,197,94,0.3)]' : 'bg-slate-800/40 border-slate-700 hover:border-blue-500/50' }}
                                    border rounded-md flex flex-col items-center justify-center"
                                >
                                    <span class="font-mono text-[8px] {{ $isReal ? 'text-green-400 font-bold' : 'text-slate-600 group-hover:text-blue-400' }}">
                                        {{ $isReal ? 'PHY' : 'VRT' }}
                                    </span>

                                    <div class="mt-1 w-1.5 h-1.5 rounded-full {{ $isReal ? 'bg-green-400 animate-pulse' : 'bg-slate-700 group-hover:bg-blue-500' }}"></div>

                                    <div class="absolute bottom-full mb-2 opacity-0 group-hover:opacity-100 transition duration-200 pointer-events-none z-20">
                                        <div class="bg-black/90 border border-slate-700 text-slate-300 text-[10px] p-2 rounded shadow-xl font-mono whitespace-nowrap">
                                            <div class="text-blue-400 font-bold mb-1">NODE: {{ $id }}</div>
                                            <div>TYPE: {{ $isReal ? 'PHYSICAL (ESP32)' : 'VIRTUAL TWIN' }}</div>
                                            <div>TEMP: <span class="text-white">{{ $isReal ? ($latest->temp ?? '--') : rand(28,32) }}°C</span></div>
                                        </div>
                                    </div>
                                </div>
                            @endfor
                        </div>
                    </div>
                    
                    <div class="px-6 py-3 bg-slate-900/50 border-t border-slate-800 flex justify-between text-[9px] font-mono text-slate-500 uppercase">
                        <div class="flex items-center gap-2"><span class="w-2 h-2 bg-green-500/20 border border-green-500 rounded-full"></span> Physical Node</div>
                        <div class="flex items-center gap-2"><span class="w-2 h-2 bg-slate-800 border border-slate-600 rounded-full"></span> Virtual Node</div>
                    </div>
                </div>

                <div class="bg-slate-900 border border-slate-800 rounded-xl p-6 h-full flex flex-col justify-center">
                    <h3 class="text-slate-400 text-xs font-mono uppercase tracking-widest mb-6">Manual Override Controls</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <button onclick="showToast('⚠ ALARM TEST INITIATED', 'danger')" class="bg-red-500/10 hover:bg-red-500/20 text-red-500 border border-red-500/50 font-mono font-bold py-4 px-6 rounded transition flex justify-center items-center gap-2 shadow-[0_0_15px_rgba(239,68,68,0.1)] hover:shadow-[0_0_25px_rgba(239,68,68,0.3)] active:scale-95">
                            <span class="animate-pulse">⚠</span> TEST ALARM
                        </button>
                        <button onclick="showToast('✔ BUZZER SILENCED', 'success')" class="bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 font-mono font-bold py-4 px-6 rounded transition active:scale-95">
                            SILENCE BUZZER
                        </button>
                        <button onclick="showToast('✇ VENTILATION FANS ENGAGED', 'info')" class="col-span-2 bg-blue-500/10 hover:bg-blue-500/20 text-blue-400 border border-blue-500/50 font-mono font-bold py-3 px-6 rounded transition active:scale-95">
                            TOGGLE VENTILATION FAN
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // --- TOAST NOTIFICATION SYSTEM ---
        function showToast(message, type = 'info') {
            const container = document.getElementById('toast-container');
            let colors = 'border-blue-500 bg-blue-900/90 text-blue-100 shadow-blue-500/20';
            let icon = 'ℹ';
            if (type === 'danger') { colors = 'border-red-500 bg-red-900/90 text-red-100 shadow-red-500/20'; icon = '⚠'; }
            else if (type === 'success') { colors = 'border-green-500 bg-green-900/90 text-green-100 shadow-green-500/20'; icon = '✔'; }

            const toast = document.createElement('div');
            toast.className = `flex items-center gap-3 px-6 py-4 rounded border ${colors} shadow-lg backdrop-blur-md transition-all duration-500 transform translate-x-full opacity-0 font-mono text-sm tracking-wide pointer-events-auto`;
            toast.innerHTML = `<span class="text-lg">${icon}</span> <span>${message}</span>`;
            container.appendChild(toast);
            requestAnimationFrame(() => { toast.classList.remove('translate-x-full', 'opacity-0'); });
            setTimeout(() => { toast.classList.add('translate-x-full', 'opacity-0'); setTimeout(() => toast.remove(), 500); }, 3000);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // --- CHART INIT ---
            const rawData = @json($history);
            const labels = rawData.map(d => new Date(d.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'}));
            const tempData = rawData.map(d => d.temp);
            const gasData = rawData.map(d => d.co2);

            const ctx = document.getElementById('sensorChart').getContext('2d');
            let gradientTemp = ctx.createLinearGradient(0, 0, 0, 400); gradientTemp.addColorStop(0, 'rgba(239, 68, 68, 0.4)'); gradientTemp.addColorStop(1, 'rgba(239, 68, 68, 0)');
            let gradientGas = ctx.createLinearGradient(0, 0, 0, 400); gradientGas.addColorStop(0, 'rgba(59, 130, 246, 0.4)'); gradientGas.addColorStop(1, 'rgba(59, 130, 246, 0)');

            Chart.defaults.color = '#64748b'; Chart.defaults.borderColor = '#1e293b'; Chart.defaults.font.family = '"JetBrains Mono", monospace';

            const myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        { label: 'Temp (°C)', data: tempData, borderColor: '#ef4444', backgroundColor: gradientTemp, borderWidth: 2, tension: 0.4, fill: true, pointRadius: 4 },
                        { label: 'Gas (PPM)', data: gasData, borderColor: '#3b82f6', backgroundColor: gradientGas, borderWidth: 2, tension: 0.4, yAxisID: 'y_gas', fill: true, pointRadius: 4 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false, animation: { duration: 1000 }, interaction: { mode: 'index', intersect: false },
                    scales: { x: { grid: { display: false } }, y: { position: 'left', grid: { color: '#1e293b' } }, y_gas: { position: 'right', grid: { display: false } } }
                }
            });

            // --- LIVE DATA FETCH ---
            setInterval(() => {
                fetch('/live-data')
                    .then(response => response.json())
                    .then(data => {
                        // 1. Update Basic Cards
                        document.getElementById('live-temp').innerText = data.temp;
                        document.getElementById('live-humid').innerText = data.humidity;
                        document.getElementById('live-gas').innerText = data.co2;

                        // 2. Update AI Report
                        if (data.ai_report) {
                            const report = data.ai_report;
                            const statusText = document.getElementById('ai-status-text');
                            const glow = document.getElementById('status-glow');

                            // Text Updates
                            statusText.innerText = report.status;
                            document.getElementById('ai-cluster-count').innerText = report.total_clusters;
                            document.getElementById('ai-risk-badge').innerText = "LIVE ANALYSIS";
                            
                            // Virtual Count Calculation
                            const totalSensors = report.sensor_count || 64;
                            document.getElementById('ai-virtual-count').innerText = (totalSensors - 1);

                            // Colors
                            if (report.status === 'CRITICAL') {
                                statusText.className = "text-red-500 drop-shadow-[0_0_15px_rgba(239,68,68,0.8)]";
                                glow.className = "absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-red-500 rounded-full opacity-20 blur-3xl animate-pulse";
                            } else if (report.status === 'WARNING') {
                                statusText.className = "text-yellow-400 drop-shadow-[0_0_15px_rgba(250,204,21,0.8)]";
                                glow.className = "absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-yellow-500 rounded-full opacity-20 blur-3xl animate-pulse";
                            } else {
                                statusText.className = "text-green-500 drop-shadow-[0_0_15px_rgba(34,197,94,0.6)]";
                                glow.className = "absolute top-0 right-0 -mt-10 -mr-10 w-40 h-40 bg-green-500 rounded-full opacity-10 blur-3xl animate-pulse";
                            }
                        }

                        // 3. Update Chart
                        if (myChart.data.labels[myChart.data.labels.length - 1] !== data.timestamp) {
                            myChart.data.labels.push(data.timestamp);
                            myChart.data.datasets[0].data.push(data.temp);
                            myChart.data.datasets[1].data.push(data.co2);
                            if (myChart.data.labels.length > 20) {
                                myChart.data.labels.shift(); myChart.data.datasets[0].data.shift(); myChart.data.datasets[1].data.shift();
                            }
                            myChart.update();
                        }
                    });
            }, 2000);
        });
    </script>
</body>
</html>
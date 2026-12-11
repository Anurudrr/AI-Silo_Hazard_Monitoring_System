# Java Sensor Gateway

A dependency-free Java 17+ program that sits between the silo sensors and the Laravel dashboard.

- **SensorSimulator** produces realistic temperature, humidity and CO2 readings. `--hazard` makes the silo heat up.
- **GridRiskAnalyzer** is a Java port of `app/Services/RiskAnalysisService.php`. It builds a 4x4x4 grid of 64 virtual sensors, finds hot clusters with a 3D flood fill, ranks them and reports SAFE / WARNING / CRITICAL.
- **LaravelClient** posts each reading to `POST /api/sensor-readings` using Java's built-in `HttpClient`.

## Setup

1. In the Laravel `.env`, set a secret: `SENSOR_API_KEY=some-long-random-string`
2. Make sure the app is running (`php artisan serve`) and migrated.

## Build

```bash
cd java-sensor-gateway
mkdir out
javac -d out $(find src -name "*.java")          # Linux / macOS
# Windows PowerShell:
# javac -d out (Get-ChildItem -Recurse src -Filter *.java).FullName
```

## Run

```bash
# Self-test (no network needed)
java -cp out com.silo.gateway.Main --selftest

# Preview the analysis without contacting Laravel
java -cp out com.silo.gateway.Main --dry-run --hazard --count 20 --interval 1

# Send live readings to the dashboard every 5 seconds
java -cp out com.silo.gateway.Main --url http://localhost:8000 --key YOUR_SECRET --name Silo-A --interval 5

# Same, but simulate a heating event so the dashboard turns CRITICAL
java -cp out com.silo.gateway.Main --url http://localhost:8000 --key YOUR_SECRET --hazard
```

Open `/command-center` in the browser to watch the readings arrive.

## Options

| Option | Meaning | Default |
|--------|---------|---------|
| `--url` | Laravel base URL | `http://localhost:8000` |
| `--key` | API key (or env `SENSOR_API_KEY`) | none |
| `--name` | Sensor / silo name | `Silo-A` |
| `--interval` | Seconds between readings | `5` |
| `--count` | Number of readings (0 = forever) | `0` |
| `--hazard` | Simulate a heating event | off |
| `--dry-run` | Analyze only, do not send | off |
| `--selftest` | Run built-in checks and exit | off |

package com.silo.gateway;

import java.util.Random;

/**
 * Silo sensor gateway.
 *
 *   java -cp out com.silo.gateway.Main --dry-run --hazard --count 20
 *   java -cp out com.silo.gateway.Main --url http://localhost:8000 --key SECRET --interval 5
 *   java -cp out com.silo.gateway.Main --selftest
 */
public class Main {

    public static void main(String[] args) throws Exception {
        String url = "http://localhost:8000";
        String key = System.getenv().getOrDefault("SENSOR_API_KEY", "");
        String name = "Silo-A";
        int intervalSec = 5;
        int count = 0; // 0 = run forever
        boolean dryRun = false, hazard = false, selfTest = false;

        for (int i = 0; i < args.length; i++) {
            switch (args[i]) {
                case "--url" -> url = args[++i];
                case "--key" -> key = args[++i];
                case "--name" -> name = args[++i];
                case "--interval" -> intervalSec = Integer.parseInt(args[++i]);
                case "--count" -> count = Integer.parseInt(args[++i]);
                case "--dry-run" -> dryRun = true;
                case "--hazard" -> hazard = true;
                case "--selftest" -> selfTest = true;
                default -> {
                    System.err.println("Unknown option: " + args[i]);
                    System.exit(2);
                }
            }
        }

        if (selfTest) {
            System.exit(SelfTest.run() ? 0 : 1);
        }
        if (!dryRun && key.isBlank()) {
            System.err.println("Missing API key. Use --key or set SENSOR_API_KEY (or use --dry-run).");
            System.exit(2);
        }

        SensorSimulator simulator = new SensorSimulator(name, hazard, new Random());
        GridRiskAnalyzer analyzer = new GridRiskAnalyzer();
        LaravelClient client = dryRun ? null : new LaravelClient(url, key);

        for (int n = 1; count == 0 || n <= count; n++) {
            SensorReading r = simulator.next();
            RiskReport report = analyzer.analyze(r);

            String sent = "dry-run";
            if (client != null) {
                try {
                    sent = "HTTP " + client.send(r);
                } catch (Exception e) {
                    sent = "send failed: " + e.getMessage();
                }
            }
            System.out.printf("#%d %s temp=%.1fC hum=%.1f%% co2=%.0fppm -> %s (risk %.1f%%, %d zone(s)) [%s]%n",
                    n, r.entryName(), r.temp(), r.humidity(), r.co2(),
                    report.status(), report.riskScore(), report.totalClusters(), sent);

            if (report.primaryThreat() != null && !report.status().equals("SAFE")) {
                ThreatZone t = report.primaryThreat();
                System.out.printf("   ALERT %s: %d hot sensors, peak %.1fC, score %.1f%n",
                        t.id(), t.size(), t.maxTemp(), t.score());
            }
            if (count == 0 || n < count) {
                Thread.sleep(intervalSec * 1000L);
            }
        }
    }
}

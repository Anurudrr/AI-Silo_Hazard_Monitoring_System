package com.silo.gateway;

import java.util.Random;

/** Dependency-free checks so the module can be verified without JUnit. */
final class SelfTest {

    private static int failures = 0;

    static boolean run() {
        GridRiskAnalyzer analyzer = new GridRiskAnalyzer(new Random(42));

        RiskReport cool = analyzer.analyze(new SensorReading("t", 22.0, 50, 400));
        check("cool silo is SAFE", cool.status().equals("SAFE"));
        check("cool silo has no clusters", cool.totalClusters() == 0);
        check("grid has 64 sensors", cool.sensorCount() == 64);

        RiskReport hot = analyzer.analyze(new SensorReading("t", 36.0, 50, 400));
        check("hot silo detects a cluster", hot.totalClusters() >= 1);
        check("hot silo is not SAFE", !hot.status().equals("SAFE"));
        check("risk is capped at 100", hot.riskScore() <= 100);

        String json = new SensorReading("Silo \"A\"", 25.5, 60, 450).toJson();
        check("json escapes quotes", json.contains("Silo \\\"A\\\""));
        check("json has temp", json.contains("\"temp\":25.50"));

        System.out.println(failures == 0 ? "All self-tests passed." : failures + " self-test(s) FAILED.");
        return failures == 0;
    }

    private static void check(String name, boolean ok) {
        System.out.println((ok ? "  PASS  " : "  FAIL  ") + name);
        if (!ok) failures++;
    }
}

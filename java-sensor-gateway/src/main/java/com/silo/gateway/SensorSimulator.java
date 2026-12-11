package com.silo.gateway;

import java.util.Random;

/**
 * Generates realistic silo readings. Temperature follows a slow sine wave around a
 * baseline, and in "hazard" mode it drifts upward so the system eventually shows a hot spot.
 */
public class SensorSimulator {

    private final String entryName;
    private final boolean hazardMode;
    private final Random random;
    private int tick = 0;

    public SensorSimulator(String entryName, boolean hazardMode, Random random) {
        this.entryName = entryName;
        this.hazardMode = hazardMode;
        this.random = random;
    }

    public SensorReading next() {
        tick++;
        double temp = 24 + 3 * Math.sin(tick / 6.0) + noise(0.4);
        if (hazardMode) {
            temp += Math.min(tick * 0.35, 12); // heating event: climbs past 30C
        }
        double humidity = clamp(55 + 6 * Math.cos(tick / 9.0) + noise(1.0), 0, 100);
        double co2 = Math.max(350, 420 + (temp - 24) * 25 + noise(8));
        return new SensorReading(entryName, temp, humidity, co2);
    }

    private double noise(double amplitude) {
        return (random.nextDouble() * 2 - 1) * amplitude;
    }

    private static double clamp(double v, double lo, double hi) {
        return Math.max(lo, Math.min(hi, v));
    }
}

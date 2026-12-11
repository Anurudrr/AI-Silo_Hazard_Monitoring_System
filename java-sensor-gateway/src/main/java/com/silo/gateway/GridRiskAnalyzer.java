package com.silo.gateway;

import java.util.ArrayDeque;
import java.util.ArrayList;
import java.util.Comparator;
import java.util.List;
import java.util.Random;

/**
 * Java port of the hazard logic in app/Services/RiskAnalysisService.php.
 *
 * Builds a 4x4x4 "virtual twin" grid of 64 sensors from one real reading, finds
 * connected hot clusters with a 3D flood fill, ranks them, and derives a status.
 */
public class GridRiskAnalyzer {

    public static final double TEMP_THRESHOLD = 30.0; // above this a sensor is "hot"
    public static final int GRID_SIZE = 4;            // 4 x 4 x 4 = 64 sensors

    private static final int[][] DIRECTIONS = {
            {1, 0, 0}, {-1, 0, 0}, {0, 1, 0}, {0, -1, 0}, {0, 0, 1}, {0, 0, -1}
    };

    private final Random random;

    public GridRiskAnalyzer() {
        this(new Random());
    }

    /** Pass a seeded Random for repeatable results (used by the self-test). */
    public GridRiskAnalyzer(Random random) {
        this.random = random;
    }

    public RiskReport analyze(SensorReading reading) {
        double[][][] temps = generateVirtualGrid(reading.temp());
        List<List<double[]>> clusters = findClusters(temps);
        List<ThreatZone> ranked = rankClusters(clusters);

        double globalRisk = 0;
        String status = "SAFE";
        if (!ranked.isEmpty()) {
            globalRisk = Math.min(100, ranked.get(0).score());
            if (globalRisk > 80) {
                status = "CRITICAL";
            } else if (globalRisk > 40) {
                status = "WARNING";
            }
        }
        return new RiskReport(round1(globalRisk), status, clusters.size(),
                ranked.isEmpty() ? null : ranked.get(0),
                GRID_SIZE * GRID_SIZE * GRID_SIZE, ranked);
    }

    // Step 1: virtual twin. Natural variation of +/- 2 degrees around the real reading.
    private double[][][] generateVirtualGrid(double baseTemp) {
        double[][][] grid = new double[GRID_SIZE][GRID_SIZE][GRID_SIZE];
        for (int z = 0; z < GRID_SIZE; z++) {
            for (int y = 0; y < GRID_SIZE; y++) {
                for (int x = 0; x < GRID_SIZE; x++) {
                    double t = baseTemp + (random.nextInt(41) - 20) / 10.0;
                    // Same demo rule as the PHP engine: a real reading above 30C creates a hot pocket.
                    if (baseTemp > TEMP_THRESHOLD && x < 2 && y < 2 && z == 0) {
                        t += 15 + random.nextInt(11);
                    }
                    grid[x][y][z] = t;
                }
            }
        }
        return grid;
    }

    // Step 2: 3D flood fill over sensors that are hot and touching (6 neighbours).
    private List<List<double[]>> findClusters(double[][][] temps) {
        boolean[][][] visited = new boolean[GRID_SIZE][GRID_SIZE][GRID_SIZE];
        List<List<double[]>> clusters = new ArrayList<>();

        for (int z = 0; z < GRID_SIZE; z++) {
            for (int y = 0; y < GRID_SIZE; y++) {
                for (int x = 0; x < GRID_SIZE; x++) {
                    if (temps[x][y][z] <= TEMP_THRESHOLD || visited[x][y][z]) {
                        continue;
                    }
                    List<double[]> cluster = new ArrayList<>();
                    ArrayDeque<int[]> stack = new ArrayDeque<>();
                    stack.push(new int[]{x, y, z});
                    visited[x][y][z] = true;

                    while (!stack.isEmpty()) {
                        int[] c = stack.pop();
                        cluster.add(new double[]{c[0], c[1], c[2], temps[c[0]][c[1]][c[2]]});
                        for (int[] d : DIRECTIONS) {
                            int nx = c[0] + d[0], ny = c[1] + d[1], nz = c[2] + d[2];
                            if (nx < 0 || ny < 0 || nz < 0
                                    || nx >= GRID_SIZE || ny >= GRID_SIZE || nz >= GRID_SIZE) {
                                continue;
                            }
                            if (temps[nx][ny][nz] > TEMP_THRESHOLD && !visited[nx][ny][nz]) {
                                visited[nx][ny][nz] = true;
                                stack.push(new int[]{nx, ny, nz});
                            }
                        }
                    }
                    clusters.add(cluster);
                }
            }
        }
        return clusters;
    }

    // Step 3: score = (cluster volume * 5) + (heat above threshold * 2), highest first.
    private List<ThreatZone> rankClusters(List<List<double[]>> clusters) {
        List<ThreatZone> ranked = new ArrayList<>();
        for (int i = 0; i < clusters.size(); i++) {
            List<double[]> sensors = clusters.get(i);
            double maxTemp = 0;
            for (double[] s : sensors) {
                maxTemp = Math.max(maxTemp, s[3]);
            }
            double score = sensors.size() * 5 + (maxTemp - TEMP_THRESHOLD) * 2;
            ranked.add(new ThreatZone("Zone-" + (i + 1), sensors.size(), round1(maxTemp), round1(score)));
        }
        ranked.sort(Comparator.comparingDouble(ThreatZone::score).reversed());
        return ranked;
    }

    private static double round1(double v) {
        return Math.round(v * 10.0) / 10.0;
    }
}

package com.silo.gateway;

import java.util.List;

/** Result of one hazard analysis run. */
public record RiskReport(double riskScore, String status, int totalClusters,
                         ThreatZone primaryThreat, int sensorCount, List<ThreatZone> zones) {
}

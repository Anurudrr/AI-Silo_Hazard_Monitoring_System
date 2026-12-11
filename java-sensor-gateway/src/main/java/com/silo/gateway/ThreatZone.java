package com.silo.gateway;

/** A connected group of hot sensors in the silo grid. */
public record ThreatZone(String id, int size, double maxTemp, double score) {
}

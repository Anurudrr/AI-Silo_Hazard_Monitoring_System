package com.silo.gateway;

import java.util.Locale;

/** One reading from a silo sensor node. */
public record SensorReading(String entryName, double temp, double humidity, double co2) {

    /** JSON body expected by the Laravel POST /api/sensor-readings endpoint. */
    public String toJson() {
        return String.format(Locale.ROOT,
                "{\"entry_name\":\"%s\",\"temp\":%.2f,\"humidity\":%.2f,\"co2\":%.2f}",
                entryName.replace("\\", "\\\\").replace("\"", "\\\""), temp, humidity, co2);
    }
}

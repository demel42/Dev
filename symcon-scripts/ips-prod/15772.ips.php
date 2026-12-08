<?php

declare(strict_types=1);

function getAveragePingMs(string $host, int $count = 5): ?float
{
    // Hostnamen oder IP-Adresse sicher validieren
    $validHost = filter_var($host, FILTER_VALIDATE_IP)
        ?: filter_var($host, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME);

    if (!$validHost) {
        return null;
    }

    $safeHost = escapeshellarg($validHost);
    $count = max(1, min(60, $count)); // Auf maximal 60 Pings pro Minute begrenzen

    // Linux/macOS: -c = Anzahl der Pakete, -i = Intervall (1s), -W = Timeout (2s)
    exec("ping -c {$count} -i 1 -W 2 {$safeHost}", $output, $exitCode);

    // Exit-Code 0 bedeutet, mindestens ein Paket kam an
    if ($exitCode !== 0) {
        return null;
    }

    // Die Zusammenfassungszeile (z. B. "rtt min/avg/max/mdev = 12.345/14.567/...") auslesen
    foreach (array_reverse($output) as $line) {
        if (preg_match('/=\s*[\d.]+\/([\d.]+)\/[\d.]+\/[\d.]+\s*ms/', $line, $matches)) {
            return round((float) $matches[1], 2);
        }
    }

    return null;
}

// Beispielaufruf: 5 Pings durchführen und Durchschnitt ausgeben
$avg = getAveragePingMs('8.8.8.8', 5);

if ($avg !== null) {
    echo date('Y-m-d H:i') . " - Durchschnitt: {$avg} ms\n";
} else {
    echo date('Y-m-d H:i') . " - Host nicht erreichbar\n";
}

<?php
require __DIR__ . '/../agent-lib.php';
// Current weather — Auckland — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('weather-auckland-now', 50, 'Current weather conditions for Auckland from Open-Meteo public data, clean JSON for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://api.open-meteo.com/v1/forecast?latitude=-36.85&longitude=174.76&current=temperature_2m,relative_humidity_2m,wind_speed_10m,weather_code');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Current weather — Auckland\nSource: Open-Meteo (public data, CC BY 4.0), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

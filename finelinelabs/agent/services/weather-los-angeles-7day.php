<?php
require __DIR__ . '/../agent-lib.php';
// 7-day weather forecast — Los Angeles — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('weather-los-angeles-7day', 50, '7-day daily forecast for Los Angeles from Open-Meteo public data, clean JSON for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://api.open-meteo.com/v1/forecast?latitude=34.05&longitude=-118.24&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&forecast_days=7');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# 7-day weather forecast — Los Angeles\nSource: Open-Meteo (public data, CC BY 4.0), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

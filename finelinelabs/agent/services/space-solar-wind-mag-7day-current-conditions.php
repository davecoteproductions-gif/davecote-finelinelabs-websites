<?php
require __DIR__ . '/../agent-lib.php';
// Solar Wind Magnetic Field (7-Day) — current conditions — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('space-solar-wind-mag-7day-current-conditions', 50, 'Live solar wind magnetic field (7-day) from NOAA SWPC public data, repackaged clean for agents (current conditions focus). No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://services.swpc.noaa.gov/products/solar-wind/mag-7-day.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Solar Wind Magnetic Field (7-Day) — current conditions\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

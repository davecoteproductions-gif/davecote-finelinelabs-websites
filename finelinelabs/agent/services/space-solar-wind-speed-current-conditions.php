<?php
require __DIR__ . '/../agent-lib.php';
// Solar Wind Speed Summary — current conditions — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('space-solar-wind-speed-current-conditions', 50, 'Live solar wind speed summary from NOAA SWPC public data, repackaged clean for agents (current conditions focus). No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://services.swpc.noaa.gov/products/summary/solar-wind-speed.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Solar Wind Speed Summary — current conditions\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

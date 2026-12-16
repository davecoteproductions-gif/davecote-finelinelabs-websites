<?php
require __DIR__ . '/../agent-lib.php';
// 10.7 Cm Solar Radio Flux — current conditions — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('space-f107-flux-current-conditions', 50, 'Live 10.7 cm solar radio flux from NOAA SWPC public data, repackaged clean for agents (current conditions focus). No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://services.swpc.noaa.gov/json/f107_cm_flux.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# 10.7 Cm Solar Radio Flux — current conditions\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

<?php
require __DIR__ . '/../agent-lib.php';
// Solar Region / Sunspot Report — alert watch — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('space-sunspot-report-alert-watch', 50, 'Live solar region / sunspot report from NOAA SWPC public data, repackaged clean for agents (alert watch focus). No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://services.swpc.noaa.gov/json/solar_regions.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Solar Region / Sunspot Report — alert watch\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

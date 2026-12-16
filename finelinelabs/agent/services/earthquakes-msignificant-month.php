<?php
require __DIR__ . '/../agent-lib.php';
// Earthquakes Msignificant+ past month (USGS) — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('earthquakes-msignificant-month', 50, 'USGS earthquake feed: magnitude significant events over the past month, GeoJSON cleaned for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/significant_month.geojson');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Earthquakes Msignificant+ past month (USGS)\nSource: USGS Earthquake Hazards Program (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

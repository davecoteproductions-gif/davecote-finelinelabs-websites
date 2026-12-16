<?php
require __DIR__ . '/../agent-lib.php';
// Earthquakes Msignificant+ past week (USGS) — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('earthquakes-msignificant-week', 50, 'USGS earthquake feed: magnitude significant events over the past week, GeoJSON cleaned for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/significant_week.geojson');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Earthquakes Msignificant+ past week (USGS)\nSource: USGS Earthquake Hazards Program (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

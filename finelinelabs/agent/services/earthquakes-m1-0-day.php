<?php
require __DIR__ . '/../agent-lib.php';
// Earthquakes M1.0+ past day (USGS) — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('earthquakes-m1-0-day', 50, 'USGS earthquake feed: magnitude 1.0 events over the past day, GeoJSON cleaned for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/1.0_day.geojson');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Earthquakes M1.0+ past day (USGS)\nSource: USGS Earthquake Hazards Program (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

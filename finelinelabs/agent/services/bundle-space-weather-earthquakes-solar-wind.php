<?php
require __DIR__ . '/../agent-lib.php';
// Data bundle: NOAA space-weather scales + USGS M4.5+ earthquakes (day) + solar wind speed — live public data bundle, attributed. Any fetch failure = 502, no charge.
fl_serve('bundle-space-weather-earthquakes-solar-wind', 250, 'One pay-per-call bundle for agents: NOAA space-weather scales, USGS M4.5+ earthquakes (day), solar wind speed, clean text, sources attributed. No charge if a source is unavailable.', function () {
    $parts = [];
    $parts[] = ['NOAA space-weather scales', fl_fetch_text('https://services.swpc.noaa.gov/products/noaa-scales.json')];
    $parts[] = ['USGS M4.5+ earthquakes (day)', fl_fetch_text('https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/4.5_day.geojson')];
    $parts[] = ['solar wind speed', fl_fetch_text('https://services.swpc.noaa.gov/products/summary/solar-wind-speed.json')];
    $out = "# Data bundle: NOAA space-weather scales + USGS M4.5+ earthquakes (day) + solar wind speed\nFetched " . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n";
    foreach ($parts as [$label, $raw]) {
        if ($raw === null) return null;
        $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
        $out .= "\n## $label\n" . substr(trim($body), 0, 15000) . "\n";
    }
    return $out;
});

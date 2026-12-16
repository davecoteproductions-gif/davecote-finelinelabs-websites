<?php
require __DIR__ . '/../agent-lib.php';
// Data bundle: USGS M4.5+ earthquakes (day) + BBC World headlines — live public data bundle, attributed. Any fetch failure = 502, no charge.
fl_serve('bundle-earthquakes-bbc-world', 100, 'One pay-per-call bundle for agents: USGS M4.5+ earthquakes (day), BBC World headlines, clean text, sources attributed. No charge if a source is unavailable.', function () {
    $parts = [];
    $parts[] = ['USGS M4.5+ earthquakes (day)', fl_fetch_text('https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/4.5_day.geojson')];
    $parts[] = ['BBC World headlines', fl_fetch_text('https://feeds.bbci.co.uk/news/world/rss.xml')];
    $out = "# Data bundle: USGS M4.5+ earthquakes (day) + BBC World headlines\nFetched " . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n";
    foreach ($parts as [$label, $raw]) {
        if ($raw === null) return null;
        $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
        $out .= "\n## $label\n" . substr(trim($body), 0, 15000) . "\n";
    }
    return $out;
});

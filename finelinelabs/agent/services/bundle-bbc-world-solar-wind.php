<?php
require __DIR__ . '/../agent-lib.php';
// Data bundle: BBC World headlines + solar wind speed — live public data bundle, attributed. Any fetch failure = 502, no charge.
fl_serve('bundle-bbc-world-solar-wind', 100, 'One pay-per-call bundle for agents: BBC World headlines, solar wind speed, clean text, sources attributed. No charge if a source is unavailable.', function () {
    $parts = [];
    $parts[] = ['BBC World headlines', fl_fetch_text('https://feeds.bbci.co.uk/news/world/rss.xml')];
    $parts[] = ['solar wind speed', fl_fetch_text('https://services.swpc.noaa.gov/products/summary/solar-wind-speed.json')];
    $out = "# Data bundle: BBC World headlines + solar wind speed\nFetched " . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n";
    foreach ($parts as [$label, $raw]) {
        if ($raw === null) return null;
        $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
        $out .= "\n## $label\n" . substr(trim($body), 0, 15000) . "\n";
    }
    return $out;
});

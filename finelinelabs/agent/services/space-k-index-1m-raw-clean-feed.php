<?php
require __DIR__ . '/../agent-lib.php';
// Planetary K-Index (1-Minute) — raw clean feed — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('space-k-index-1m-raw-clean-feed', 50, 'Live planetary K-index (1-minute) from NOAA SWPC public data, repackaged clean for agents (raw clean feed focus). No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://services.swpc.noaa.gov/json/planetary_k_index_1m.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Planetary K-Index (1-Minute) — raw clean feed\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

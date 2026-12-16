<?php
require __DIR__ . '/../agent-lib.php';
// CubeSat orbital elements — current elements — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('cubesat-orbital-elements-current-elements', 50, 'Current CubeSat-group orbital element set from CelesTrak public data (current elements), clean for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://celestrak.org/NORAD/elements/gp.php?GROUP=cubesat&FORMAT=json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# CubeSat orbital elements — current elements\nSource: CelesTrak (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

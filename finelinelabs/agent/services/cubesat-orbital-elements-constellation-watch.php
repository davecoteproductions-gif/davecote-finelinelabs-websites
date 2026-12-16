<?php
require __DIR__ . '/../agent-lib.php';
// CubeSat orbital elements — constellation watch — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('cubesat-orbital-elements-constellation-watch', 50, 'Current CubeSat-group orbital element set from CelesTrak public data (constellation watch), clean for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://celestrak.org/NORAD/elements/gp.php?GROUP=cubesat&FORMAT=json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# CubeSat orbital elements — constellation watch\nSource: CelesTrak (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

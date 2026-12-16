<?php
require __DIR__ . '/../agent-lib.php';
// People currently in space (by craft) — agent brief — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('people-in-space-agent-brief', 50, 'People currently in space (by craft), from public tracking data, clean for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('http://api.open-notify.org/astros.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# People currently in space (by craft) — agent brief\nSource: wheretheiss.at / Open Notify (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

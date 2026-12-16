<?php
require __DIR__ . '/../agent-lib.php';
// Orbital elements — resource satellite group — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('orbital-elements-resource', 50, 'Current orbital element set (JSON) for the resource satellite group from CelesTrak public data, clean for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://celestrak.org/NORAD/elements/gp.php?GROUP=resource&FORMAT=json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Orbital elements — resource satellite group\nSource: CelesTrak (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

<?php
require __DIR__ . '/../agent-lib.php';
// ISS position (Open Notify feed) — raw clean feed — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('iss-position-open-notify-raw-clean-feed', 50, 'ISS position (Open Notify feed), from public tracking data, clean for agents. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('http://api.open-notify.org/iss-now.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# ISS position (Open Notify feed) — raw clean feed\nSource: wheretheiss.at / Open Notify (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

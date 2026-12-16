<?php
require __DIR__ . '/../agent-lib.php';
// Goes Primary Integral Electrons (1-Day) — current conditions — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('space-goes-electrons-1day-current-conditions', 50, 'Live GOES primary integral electrons (1-day) from NOAA SWPC public data, repackaged clean for agents (current conditions focus). No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://services.swpc.noaa.gov/json/goes/primary/integral-electrons-1-day.json');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Goes Primary Integral Electrons (1-Day) — current conditions\nSource: NOAA Space Weather Prediction Center (public data), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

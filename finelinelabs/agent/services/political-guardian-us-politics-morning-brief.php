<?php
require __DIR__ . '/../agent-lib.php';
// The Guardian US Politics — morning brief — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('political-guardian-us-politics-morning-brief', 50, 'Current The Guardian US Politics headlines as clean text for agents, source attributed, neutral presentation. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://www.theguardian.com/us-news/us-politics/rss');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# The Guardian US Politics — morning brief\nSource: The Guardian US Politics (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

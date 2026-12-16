<?php
require __DIR__ . '/../agent-lib.php';
// CBC Politics — headlines digest — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('political-cbc-politics-headlines-digest', 50, 'Current CBC Politics headlines as clean text for agents, source attributed, neutral presentation. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://www.cbc.ca/webfeed/rss/rss-politics');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# CBC Politics — headlines digest\nSource: CBC Politics (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

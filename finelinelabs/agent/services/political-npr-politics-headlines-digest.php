<?php
require __DIR__ . '/../agent-lib.php';
// NPR Politics — headlines digest — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('political-npr-politics-headlines-digest', 50, 'Current NPR Politics headlines as clean text for agents, source attributed, neutral presentation. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://feeds.npr.org/1014/rss.xml');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# NPR Politics — headlines digest\nSource: NPR Politics (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

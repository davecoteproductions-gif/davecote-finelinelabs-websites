<?php
require __DIR__ . '/../agent-lib.php';
// The Guardian Politics — headlines digest — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('political-guardian-politics-headlines-digest', 50, 'Current The Guardian Politics headlines as clean text for agents, source attributed, neutral presentation. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://www.theguardian.com/politics/rss');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# The Guardian Politics — headlines digest\nSource: The Guardian Politics (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

<?php
require __DIR__ . '/../agent-lib.php';
// CBC Technology — top stories clean — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('news-cbc-technology-top-stories-clean', 50, 'Current CBC Technology headlines as clean text for agents (top stories clean). Source attributed; summaries/link only, no republication of full articles. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://www.cbc.ca/webfeed/rss/rss-technology');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# CBC Technology — top stories clean\nSource: CBC Technology (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

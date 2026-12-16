<?php
require __DIR__ . '/../agent-lib.php';
// BBC Entertainment & Arts — evening brief — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('news-bbc-entertainment-arts-evening-brief', 50, 'Current BBC Entertainment & Arts headlines as clean text for agents (evening brief). Source attributed; summaries/link only, no republication of full articles. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://feeds.bbci.co.uk/news/entertainment_and_arts/rss.xml');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# BBC Entertainment & Arts — evening brief\nSource: BBC Entertainment & Arts (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

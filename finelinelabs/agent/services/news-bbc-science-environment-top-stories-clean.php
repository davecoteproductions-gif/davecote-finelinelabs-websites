<?php
require __DIR__ . '/../agent-lib.php';
// BBC Science & Environment — top stories clean — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('news-bbc-science-environment-top-stories-clean', 50, 'Current BBC Science & Environment headlines as clean text for agents (top stories clean). Source attributed; summaries/link only, no republication of full articles. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://feeds.bbci.co.uk/news/science_and_environment/rss.xml');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# BBC Science & Environment — top stories clean\nSource: BBC Science & Environment (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

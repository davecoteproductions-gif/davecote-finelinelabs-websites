<?php
require __DIR__ . '/../agent-lib.php';
// Data bundle: WikiNews.Live digest + BBC World headlines — live public data bundle, attributed. Any fetch failure = 502, no charge.
fl_serve('bundle-wikinews-bbc-world', 100, 'One pay-per-call bundle for agents: WikiNews.Live digest, BBC World headlines, clean text, sources attributed. No charge if a source is unavailable.', function () {
    $parts = [];
    $parts[] = ['WikiNews.Live digest', fl_fetch_text('https://wikinews.live')];
    $parts[] = ['BBC World headlines', fl_fetch_text('https://feeds.bbci.co.uk/news/world/rss.xml')];
    $out = "# Data bundle: WikiNews.Live digest + BBC World headlines\nFetched " . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n";
    foreach ($parts as [$label, $raw]) {
        if ($raw === null) return null;
        $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
        $out .= "\n## $label\n" . substr(trim($body), 0, 15000) . "\n";
    }
    return $out;
});

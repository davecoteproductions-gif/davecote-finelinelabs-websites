<?php
require __DIR__ . '/../agent-lib.php';
// WikiNews.Live current digest — world politics focus — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('wikinews-current-world-politics', 50, 'Current WikiNews.Live headlines as clean text with a world politics focus for agents. Source attributed. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://wikinews.live');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# WikiNews.Live current digest — world politics focus\nSource: WikiNews.Live (public site), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

<?php
require __DIR__ . '/../agent-lib.php';
// Quantum physics papers (arXiv quant-ph) — top papers clean — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('quantum-arxiv-top-papers-clean', 50, 'Latest arXiv quant-ph papers as clean text for agents (top papers clean), source attributed. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://export.arxiv.org/rss/quant-ph');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Quantum physics papers (arXiv quant-ph) — top papers clean\nSource: arXiv quant-ph (public RSS feed), fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});

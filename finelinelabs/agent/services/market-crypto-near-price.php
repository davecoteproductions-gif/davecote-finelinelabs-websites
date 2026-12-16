<?php
require __DIR__ . '/../agent-lib.php';
// Crypto price NEAR-USD (spot) — live public data, attributed. Fetch failure = 502, no charge.
fl_serve('market-crypto-near-price', 50, 'Latest spot price for NEAR-USD from Coinbase public market data, clean JSON for agents. Market data only, not financial advice. No charge if source unavailable.', function () {
    $raw = fl_fetch_text('https://api.coinbase.com/v2/prices/NEAR-USD/spot');
    if ($raw === null) return null;
    $body = (strpos(ltrim($raw), '<') === 0) ? fl_strip_html($raw) : $raw;
    return "# Crypto price NEAR-USD (spot)\nSource: Coinbase public market data, fetched "
        . gmdate('Y-m-d H:i') . " UTC via Fine Line Labs.\n\n"
        . substr(trim($body), 0, 30000);
});
